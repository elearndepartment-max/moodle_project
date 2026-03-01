// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
/**
 * Block service call and rendering defined in this file.
 *
 * @package     local_edwiserreports
 * @copyright   2021 wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
/* eslint-disable no-console */
define("local_edwiserreports/blocks/timespentoncoursev2", [
  "jquery",
  "local_edwiserreports/vendor/apexcharts",
  "local_edwiserreports/common",
  "local_edwiserreports/defaultconfig",
  "local_edwiserreports/events",
], function ($, ApexCharts, common, CFG, EdwiserReportsEvents) {
  /**
   * Block name
   */
  let blockName = "timespentoncourseblockv2";

  /**
   * DOM element selectors list.
   */
  let SELECTOR = {
    PANEL: "#timespentoncourseblockv2",
    LIST: "#timespentoncourseblockv2 .timespentoncourse-v2-list",
    EMPTY: "#timespentoncourseblockv2 .timespentoncourse-v2-empty",
    FOOTER: "#timespentoncourseblockv2 .timespentoncourse-v2-footer",
    LINK: "#timespentoncourseblockv2 .timespentoncourse-v2-link",
    FORMFILTER: '.download-links [name="filter"]',
    EXPORTGRAPH: "#apex-chart-timespentoncourse-blockv2-export",
    COHORT: ".cohort-select",
    COURSE: ".course-select",
    GROUP: ".group-select",
    STUDENT: ".student-select",
  };

  let PROMISE = {
    /**
     * Get timespent on course using filters.
     * @param {Object} filter Filter data
     * @returns {PROMISE}
     */
    GET_TIMESPENTONCOURSE: function (filter) {
      return $.ajax({
        url: CFG.requestUrl,
        type: CFG.requestType,
        dataType: CFG.requestDataType,
        data: {
          action: "get_timespentoncourse_graph_data_ajax",
          secret: M.local_edwiserreports.secret,
          lang: $("html").attr("lang"),
          data: JSON.stringify({
            filter: filter,
          }),
        },
      });
    },
  };

  /**
   * Filter for ajax.
   */
  let filter = {
    date: null,
    cohort: 0,
    course: 0,
    group: 0,
    student: 0,
    dir: $("html").attr("dir"),
    rtl: $("html").attr("dir") == "rtl" ? 1 : 0,
  };

  /**
   * Chart object (hidden export chart).
   */
  let chart = null;

  /**
   * Export chart default configs.
   */
  const exportLineChartDefault = {
    series: [],
    chart: {
      id: "timespentoncourseblockv2",
      type: "line",
      height: 350,
      toolbar: {
        show: false,
        tools: {
          download: false,
          reset: '<i class="fa fa-refresh"></i>',
        },
      },
      zoom: {
        enabled: false,
      },
    },
    markers: {
      size: 0,
    },
    stroke: {
      curve: "smooth",
      width: 2,
    },
    grid: {
      borderColor: "#e7e7e7",
    },
    xaxis: {
      categories: null,
      type: "datetime",
      labels: {
        hideOverlappingLabels: true,
        rotate: -45,
        minHeight: 100,
        maxHeight: 180,
        rotateAlways: true,
        datetimeFormatter: {
          year: "yyyy",
          month: "MMM 'yy",
          day: "dd MMM",
          hour: "",
        },
      },
      tooltip: {
        enabled: false,
      },
    },
    dataLabels: {
      enabled: false,
    },
    colors: [CFG.getColorTheme()[2]],
    noData: {
      text: M.util.get_string("nographdata", "local_edwiserreports"),
    },
  };

  const exportBarChartDefault = {
    series: [],
    chart: {
      id: "timespentoncourseblockv2",
      type: "bar",
      height: 350,
      toolbar: {
        show: false,
        tools: {
          download: false,
          reset: '<i class="fa fa-refresh"></i>',
        },
      },
    },
    plotOptions: {
      bar: {
        columnWidth: "50%",
      },
    },
    grid: {
      borderColor: "#e7e7e7",
    },
    dataLabels: {
      enabled: false,
    },
    xaxis: {
      categories: null,
      labels: {
        hideOverlappingLabels: true,
        rotate: -45,
        minHeight: 100,
        maxHeight: 180,
        rotateAlways: true,
        trim: true,
      },
      tickPlacement: "on",
    },
    colors: [CFG.getColorTheme()[2]],
    noData: {
      text: M.util.get_string("nographdata", "local_edwiserreports"),
    },
  };

  const palette = [
    "#3F7D6A",
    "#C2A36B",
    "#4A0F1E",
    "#9A895D",
    "#033333",
    "#4A8A7B",
    "#98A1AB",
  ];

  function formatShortTime(seconds) {
    let text = common.timeFormatter(seconds, {
      dataPointIndex: 0,
      short: true,
    });
    if (filter.rtl !== 1) {
      text = text.replace(/(\d)\s+([a-zA-Z]+)/g, "$1$2");
    }
    return text;
  }

  function formatDateLabel(day) {
    let date = new Date(day * 86400000);
    return date.toLocaleDateString($("html").attr("lang") || undefined, {
      day: "2-digit",
      month: "short",
    });
  }

  function updateFooter(count, show) {
    if (!show) {
      $(SELECTOR.FOOTER).addClass("d-none");
      return;
    }
    $(SELECTOR.FOOTER).removeClass("d-none");
    $(SELECTOR.LINK).text(
      M.util.get_string("viewallcoursescount", "local_edwiserreports", count)
    );
  }

  function renderList(response) {
    let labels = response.labels || [];
    let values = response.timespent || [];
    let list = $(SELECTOR.LIST);
    list.empty();

    if (response.dates !== undefined) {
      labels = response.dates.map((day) => formatDateLabel(day));
    }

    if (!values.length || !labels.length) {
      $(SELECTOR.EMPTY).removeClass("d-none");
      updateFooter(0, false);
      return;
    }

    $(SELECTOR.EMPTY).addClass("d-none");

    let total = values.reduce((sum, val) => sum + Number(val || 0), 0);
    let max = Math.max.apply(null, values);
    if (!isFinite(max)) {
      max = 0;
    }

    values.forEach(function (value, index) {
      let percent = total > 0 ? Math.round((value / total) * 100) : 0;
      let width = max > 0 ? Math.round((value / max) * 100) : 0;
      let color = palette[index % palette.length];
      let label = labels[index] !== undefined ? labels[index] : "-";
      let timeLabel = formatShortTime(value);

      let row = $(`
        <div class="timespentoncourse-v2-row">
          <div class="timespentoncourse-v2-label" title="${label}">${label}</div>
          <div class="timespentoncourse-v2-barwrap">
            <div class="timespentoncourse-v2-bar" style="width: ${width}%; background: ${color};">
              <span class="timespentoncourse-v2-time">${timeLabel}</span>
            </div>
          </div>
          <div class="timespentoncourse-v2-percent">${percent}%</div>
        </div>
      `);
      list.append(row);
    });

    updateFooter(labels.length, filter.course === 0);
  }

  function buildExportChartData(response) {
    let data;
    if (response.dates === undefined) {
      data = Object.assign({}, exportBarChartDefault);
      data.xaxis.categories = response.labels;
    } else {
      data = Object.assign({}, exportLineChartDefault);
      data.xaxis.categories = response.dates.map((date) => date * 86400000);
    }
    data.series = [
      {
        name: M.util.get_string("timespentoncourse", "local_edwiserreports"),
        data: response.timespent,
      },
    ];
    data.yaxis = {
      labels: {
        formatter: common.timeFormatter,
      },
    };
    return data;
  }

  function renderExportGraph(data) {
    if (chart !== null) {
      chart.destroy();
    }
    chart = new ApexCharts($(SELECTOR.EXPORTGRAPH).get(0), data);
    chart.render();
  }

  /**
   * Load graph/list
   */
  function loadGraph() {
    common.loader.show(SELECTOR.PANEL);

    // Set export filter to download link.
    $(SELECTOR.PANEL).find(SELECTOR.FORMFILTER).val(JSON.stringify(filter));
    $(SELECTOR.PANEL).toggleClass("is-rtl", filter.rtl === 1);

    PROMISE.GET_TIMESPENTONCOURSE(filter)
      .done(function (response) {
        renderList(response);
        renderExportGraph(buildExportChartData(response));
        common.loader.hide(SELECTOR.PANEL);
      })
      .fail(function () {
        common.loader.hide(SELECTOR.PANEL);
      });
  }

  /**
   * Reload filters.
   */
  function reloadFilter(types) {
    common.loader.show(SELECTOR.PANEL);
    common.reloadFilter(
      SELECTOR.PANEL,
      types,
      filter.cohort,
      filter.course,
      filter.group,
      function () {
        loadGraph();
      }
    );
  }

  /**
   * Initialize events.
   */
  function initEvents() {
    // Date selector listener.
    common.dateChange(function (date) {
      filter.date = date;
      loadGraph();
    });

    // Cohort selector listener.
    $("body").on("change", `${SELECTOR.PANEL} ${SELECTOR.COHORT}`, function () {
      filter.cohort = parseInt($(this).val());
      filter.course = 0;
      filter.group = 0;
      filter.student = 0;
      reloadFilter(["course", "group", "student"]);
    });

    // Course selector listener.
    $("body").on("change", `${SELECTOR.PANEL} ${SELECTOR.COURSE}`, function () {
      filter.course = parseInt($(this).val());
      filter.group = 0;
      filter.student = 0;
      reloadFilter(["group", "student"]);
    });

    // Group selector listener.
    $("body").on("change", `${SELECTOR.PANEL} ${SELECTOR.GROUP}`, function () {
      filter.group = parseInt($(this).val());
      filter.student = 0;
      reloadFilter(["student"]);
    });

    // Student selector listener.
    $("body").on(
      "change",
      `${SELECTOR.PANEL} ${SELECTOR.STUDENT}`,
      function () {
        filter.student = parseInt($(this).val());
        loadGraph();
      }
    );

    // Export to PDF.
    $(document).on(
      EdwiserReportsEvents.EXPORTGRAPHPDF + "-" + blockName,
      function () {
        let graphElement = $(SELECTOR.EXPORTGRAPH);
        common.exportGraphPDF(
          chart,
          filter,
          graphElement.width(),
          graphElement.height()
        );
      }
    );

    // Export to JPEG.
    $(document).on(
      EdwiserReportsEvents.EXPORTGRAPHJPEG + "-" + blockName,
      function () {
        common.exportGraphJPEG(chart, filter);
      }
    );

    // Export to PNG.
    $(document).on(
      EdwiserReportsEvents.EXPORTGRAPHPNG + "-" + blockName,
      function () {
        common.exportGraphPNG(chart, filter);
      }
    );

    // Export to SVG.
    $(document).on(
      EdwiserReportsEvents.EXPORTGRAPHSVG + "-" + blockName,
      function () {
        common.exportGraphSVG(chart, filter);
      }
    );
  }

  /**
   * Initialize
   * @param {function} invalidUser Callback function
   * @param {String}   currentDate Current active date
   */
  function init(invalidUser, currentDate) {
    filter.date = currentDate;

    if (!$(SELECTOR.PANEL).length) {
      return;
    }

    $(SELECTOR.PANEL).find(".singleselect").select2();
    initEvents();
    common.handleFilterSize(SELECTOR.PANEL);
    loadGraph();
  }

  /**
   * Download graph in specified format.
   *
   * @param {String} format   Format of downloading file
   * @param {String} filename Name of file
   * @param {String} response Exported data
   */
  function download(format, filename, response) {
    let data = buildExportChartData(response);
    data.chart.toolbar.show = false;
    data.tooltip = {
      enabled: false,
    };
    data.chart.animations = {
      enabled: false,
    };
    renderExportGraph(data);

    switch (format) {
      case "pdfimage":
        let graphElement = $(SELECTOR.EXPORTGRAPH);
        common.exportGraphPDF(
          chart,
          filter,
          graphElement.width(),
          graphElement.height(),
          filename
        );
        break;
      case "jpeg":
        common.exportGraphJPEG(chart, filter, filename);
        break;
      case "png":
        common.exportGraphPNG(chart, filter, filename);
        break;
      case "svg":
        common.exportGraphSVG(chart, filter, filename);
        break;
    }
  }

  return {
    init: init,
    download: download,
  };
});

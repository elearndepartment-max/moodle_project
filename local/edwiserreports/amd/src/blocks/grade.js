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
 * Grade table js.
 *
 * @package     local_edwiserreports
 * @copyright   2021 wisdmlabs <support@wisdmlabs.com>
 * @author      Yogesh Shirsath
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define("local_edwiserreports/blocks/grade", [
  "jquery",
  "core/modal_factory",
  "core/modal_events",
  "core/templates",
  "local_edwiserreports/vendor/apexcharts",
  "local_edwiserreports/common",
  "local_edwiserreports/defaultconfig",
  "local_edwiserreports/events",
  "local_edwiserreports/select2",
], function (
  $,
  ModalFactory,
  ModalEvents,
  Templates,
  ApexCharts,
  common,
  CFG,
  EdwiserReportsEvents
) {
  let blockName = "gradeblock";

  /**
   * Chart.
   */
  var chart = null;

  /**
   * Filter for ajax.
   */
  var filter = {
    cohort: 0,
    course: 0,
    group: 0,
    student: 0,
    dir: $("html").attr("dir"),
  };

  /**
   * Selectors list.
   */
  var SELECTOR = {
    PANEL: "#gradeblock",
    COHORT: ".cohort-select",
    COURSE: ".course-select",
    GROUP: ".group-select",
    STUDENT: ".student-select",
    GRAPH: ".graph",
    GRAPHLABEL: ".graph-label",
    FORMFILTER: '.download-links [name="filter"]',
    FILTERS: ".filters",
  };

  /**
   * Legend position.
   */
  var position = "right";

  /**
   * Ranges
   */
  var ranges = ["81to100", "61to80", "41to60", "21to40", "0to20"];

  /**
   * Pie chart default config.
   */
  const pieChartDefault = {
    plotOptions: {
      pie: {
        expandOnClick: false,
        donut: {
          size: "82%",
        },
      },
    },
    chart: {
      id: "grade",
      type: "donut",
      height: 240,
      toolbar: {
        show: false,
      },
      events: {},
    },
    stroke: {
      width: 0,
    },
    fill: {
      type: "solid",
    },
    legend: {
      show: false,
    },
    dataLabels: {
      enabled: false,
    },
    noData: {
      text: M.util.get_string("nographdata", "local_edwiserreports"),
    },
  };

  /**
   * Grade band colors.
   */
  const BAND_COLORS = ["#B8904C", "#2F6F65", "#21C48C", "#E34B3C"];

  /**
   * Build bands data from response.
   *
   * @param {Object} response Graph response
   * @returns {Object}
   */
  function buildBandData(response) {
    let labels = response.labels ? response.labels.slice().reverse() : [];
    let grades = response.grades ? response.grades.slice().reverse() : [];
    let normalize = function (label, fallback) {
      if (!label) {
        return fallback;
      }
      return label.replace(/\s*%\s*-\s*/g, "-").replace(/%/g, "");
    };

    let a = grades[0] || 0;
    let b = grades[1] || 0;
    let c = grades[2] || 0;
    let d = (grades[3] || 0) + (grades[4] || 0);

    return {
      total: a + b + c + d,
      labels: [
        `A (${normalize(labels[0], "81-100")})`,
        `B (${normalize(labels[1], "61-80")})`,
        `C (${normalize(labels[2], "41-60")})`,
        "D & F",
      ],
      series: [a, b, c, d],
      colors: BAND_COLORS,
      bands: [
        {
          label: `A (${normalize(labels[0], "81-100")})`,
          count: a,
          color: BAND_COLORS[0],
          ranges: ["81to100"],
        },
        {
          label: `B (${normalize(labels[1], "61-80")})`,
          count: b,
          color: BAND_COLORS[1],
          ranges: ["61to80"],
        },
        {
          label: `C (${normalize(labels[2], "41-60")})`,
          count: c,
          color: BAND_COLORS[2],
          ranges: ["41to60"],
        },
        {
          label: "D & F",
          count: d,
          color: BAND_COLORS[3],
          ranges: ["21to40", "0to20"],
        },
      ],
    };
  }

  /**
   * Render grade band list and summary.
   *
   * @param {Object} response Graph response
   * @param {Object} bandData Band data
   */
  function renderSummary(response, bandData) {
    let panel = $(SELECTOR.PANEL);
    let totalLabel = "";
    if (response.tooltip && response.tooltip.plural) {
      totalLabel = M.util.get_string(
        response.tooltip.plural,
        "local_edwiserreports"
      );
    }
    panel.find(".grade-total-value").text(bandData.total);
    panel.find(".grade-total-label").text(totalLabel);
    panel
      .find(".grade-average-value")
      .text(common.toPrecision(response.average, 2) + "%");
    panel
      .find(".grade-average-label")
      .text(M.util.get_string("averagegrade", "local_edwiserreports"));
    panel
      .find(".gradeband-title")
      .text(M.util.get_string(response.header, "local_edwiserreports"));

    let list = panel.find(".gradeband-list");
    list.empty();
    let isRtl = $("html").attr("dir") == "rtl";
    bandData.bands.forEach(function (band) {
      let width = bandData.total
        ? Math.round((band.count / bandData.total) * 100)
        : 0;
      let item = $(`
                <div class="gradeband-item d-flex align-items-center mb-2" style="${
                  isRtl ? "flex-direction: row-reverse;" : ""
                }">
                    <div class="gradeband-label" style="min-width: 110px; font-size: 13px; color: #6b7280;">${
                      band.label
                    }</div>
                    <div class="gradeband-bar flex-grow-1 mx-2" style="height: 8px; background: #f3f4f6; border-radius: 999px;">
                        <span class="gradeband-bar-fill d-block" style="height: 8px; width: ${width}%; background: ${
        band.color
      }; border-radius: 999px;"></span>
                    </div>
                    <div class="gradeband-count" style="min-width: 40px; text-align: ${
                      isRtl ? "left" : "right"
                    }; font-weight: 600; color: #111827;">${band.count}</div>
                </div>
            `);
      list.append(item);
    });
  }

  /**
   * All promises.
   */
  var PROMISE = {
    /**
     * Get graph data using filters.
     * @returns {PROMISE}
     */
    GET_GRAPH_DATA: function () {
      return $.ajax({
        url: CFG.requestUrl,
        type: CFG.requestType,
        dataType: CFG.requestDataType,
        data: {
          action: "get_grade_graph_data_ajax",
          secret: M.local_edwiserreports.secret,
          lang: $("html").attr("lang"),
          data: JSON.stringify({
            filter: filter,
          }),
        },
      });
    },

    /**
     * Get table data for popup modal based on filters and range
     * @param   {string}  range Grade range
     * @returns {PROMISE}
     */
    GET_TABLE_DATA: function (range) {
      return $.ajax({
        url: CFG.requestUrl,
        type: CFG.requestType,
        dataType: CFG.requestDataType,
        data: {
          action: "get_grade_modal_data",
          secret: M.local_edwiserreports.secret,
          lang: $("html").attr("lang"),
          data: JSON.stringify({
            filter: filter,
            range: range,
          }),
        },
      });
    },
  };

  /**
   * Create Grade Table.
   * @param {string} range Grade range.
   * @param {string} title Modal title.
   */
  function createGradeTable(rangeKey, title) {
    let rangeTitle = title;
    let rangesToLoad = Array.isArray(rangeKey) ? rangeKey : [rangeKey];
    if (!Array.isArray(rangeKey)) {
      let rangeSplit = rangeKey.split("to");
      rangeTitle = `${title} (${rangeSplit[0]}% - ${rangeSplit[1]}%)`;
    }
    ModalFactory.create({
      body: `<label class="text-center w-100 py-2">
                    <i class="fa fa-circle-o-notch fa-spin"></i>
                </label>`,
      title: rangeTitle,
    })
      .then(function (modal) {
        let modalRoot = modal.getRoot();
        modalRoot.find(".modal-dialog").addClass("modal-lg");
        modal.show();
        modalRoot.on(ModalEvents.hidden, function () {
          modal.destroy();
        });

        let requests = rangesToLoad.map(function (range) {
          return PROMISE.GET_TABLE_DATA(range);
        });
        $.when
          .apply($, requests)
          .done(function () {
            let responses =
              requests.length === 1
                ? [arguments[0]]
                : Array.from(arguments).map(function (arg) {
                    return arg[0];
                  });
            let merged = responses[0] || {};
            merged.rows = [];
            responses.forEach(function (resp) {
              if (resp && resp.rows) {
                merged.rows = merged.rows.concat(resp.rows);
              }
            });
            Templates.render("local_edwiserreports/modal_table", merged)
              .done(function (html, js) {
                Templates.replaceNodeContents(modal.getBody(), html, js);
              })
              .fail(Notification.exception);
          })
          .fail(Notification.exception);
      })
      .fail(Notification.exception);
  }

  /**
   * Render graph.
   * @param {DOM} graph Graph element
   * @param {Object} data Graph data
   */
  function renderGraph(graph, data) {
    if (chart !== null) {
      chart.destroy();
    }
    chart = new ApexCharts(graph.get(0), data);
    chart.render();
    setTimeout(function () {
      common.loader.hide(SELECTOR.PANEL);
    }, 1000);
  }

  /**
   * Load graph
   */
  function loadGraph() {
    let data;
    let bandData;
    common.loader.show(SELECTOR.PANEL);

    // Set export filter to download link.
    $(SELECTOR.PANEL).find(SELECTOR.FORMFILTER).val(JSON.stringify(filter));

    PROMISE.GET_GRAPH_DATA().done(function (response) {
      data = Object.assign({}, pieChartDefault);
      bandData = buildBandData(response);
      data.labels = bandData.labels;
      data.series = bandData.series;
      data.colors = bandData.colors;
      data.tooltip = {
        custom: function ({ series, seriesIndex, dataPointIndex, w }) {
          let value = series[seriesIndex];
          let label = w.config.labels[seriesIndex];
          let color = w.config.colors[seriesIndex];
          return `<div class="custom-donut-tooltip" style="text-align:center">
                                <div style="color: ${color};">
                                    <span style="font-weight: 500;"> ${label}:</span>
                                    <span style="font-weight: 700;"> ${value}</span>
                                </div>
                                <span style="color: black; font-size: 0.871rem;">${M.util.get_string(
                                  "clickonchartformoreinfo",
                                  "local_edwiserreports"
                                )}</span>
                            </div>`;
        },
      };
      data.chart.events.dataPointSelection = function (
        event,
        chartContext,
        config
      ) {
        let band = bandData.bands[config.dataPointIndex];
        if (!band) {
          return;
        }
        createGradeTable(band.ranges, band.label);
      };
      common.insight("#gradeblock .insight", {
        insight: {
          value: common.toPrecision(response.average, 2) + "%",
          title: "averagegrade",
        },
      });
      renderSummary(response, bandData);
      renderGraph($(SELECTOR.PANEL).find(SELECTOR.GRAPH), data);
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
   * Initialize event listeners.
   */
  function initEvents() {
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
        // Load graph data.
        loadGraph();
      }
    );

    // Export to PDF.
    $(document).on(
      EdwiserReportsEvents.EXPORTGRAPHPDF + "-" + blockName,
      function () {
        let graphElement = $(SELECTOR.PANEL).find(SELECTOR.GRAPH);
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

    // Handling legend position based on width.
    setInterval(function () {
      if (chart === null) {
        return;
      }
      let width = $(SELECTOR.PANEL).find(SELECTOR.GRAPH).width();
      var attr = $("html").attr("dir");
      let newPosition = width >= 400 ? "right" : "bottom";
      if (attr == "rtl") {
        newPosition = width >= 400 ? "left" : "bottom";
      }
      if (newPosition == position) {
        return;
      }
      position = newPosition;
      chart.updateOptions({
        legend: {
          position: position,
        },
      });
    }, 1000);
  }

  /**
   * Initialize
   * @param {function} invalidUser Callback function
   */
  function init(invalidUser) {
    if ($(SELECTOR.PANEL).length == 0) {
      return;
    }
    $(SELECTOR.PANEL).find(".singleselect").select2();
    initEvents();
    common.handleFilterSize(SELECTOR.PANEL);
    loadGraph();
  }

  /**
   * Download grade block's graph in specified format.
   *
   * @param {String} format   Format of downloading file
   * @param {String} filename Name of file
   * @param {String} data     Exported data
   */
  function download(format, filename, response) {
    let bandData = buildBandData(response);
    data = Object.assign({}, pieChartDefault);
    data.labels = bandData.labels;
    data.series = bandData.series;
    data.colors = bandData.colors;
    data.tooltip = {
      enabled: false,
    };
    data.chart.animations = {
      enabled: false,
    };
    renderGraph($(SELECTOR.PANEL).find(SELECTOR.GRAPH), data);

    switch (format) {
      case "pdfimage":
        let graphElement = $(SELECTOR.PANEL).find(SELECTOR.GRAPH);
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

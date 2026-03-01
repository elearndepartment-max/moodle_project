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
 * AnalyticsPlus Alerts report page.
 *
 * @package     local_edwiserreports
 * @author      Yogesh Shirsath
 * @copyright   2022 Wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define("local_edwiserreports/reports/analyticsplusalerts", [
  "jquery",
  "core/notification",
  "local_edwiserreports/common",
  "local_edwiserreports/defaultconfig",
  "local_edwiserreports/select2",
  "local_edwiserreports/flatpickr",
], function ($, Notification, common, CFG) {
  /**
   * Selector.
   */
  var SELECTOR = {
    PAGE: "#analyticsplusalerts",
    SEARCH: "#analyticsplusalerts .table-search-input input",
    LENGTH: "#analyticsplusalerts .length-select",
    COURSE: "#analyticsplusalerts .course-select",
    STATUS: "#analyticsplusalerts .status-select",
    TYPE: "#analyticsplusalerts .type-select",
    TABLE: "#analyticsplusalerts table",
    FORMFILTER: '#analyticsplusalerts .download-links [name="filter"]',
    DATE: ".edwiserreports-calendar",
    DATEMENU: ".edwiserreports-calendar + .dropdown-menu",
    DATEITEM: ".edwiserreports-calendar + .dropdown-menu .dropdown-item",
    DATEPICKER: ".edwiserreports-calendar + .dropdown-menu .dropdown-calendar",
    DATEPICKERINPUT: ".edwiserreports-calendar + .dropdown-menu .flatpickr",
  };

  /**
   * Datatable object.
   */
  var dataTable = null;

  /**
   * Filter object.
   */
  var filter = {
    course: 0,
    status: "all",
    type: "all",
    enrolment: "all",
    dir: $("html").attr("dir"),
    rtl: $("html").attr("dir") == "rtl" ? 1 : 0,
  };

  var flatpickr = null;

  /**
   * All promises.
   */
  var PROMISE = {
    /**
     * Get Alerts table data based on filters.
     * @param {Object} filter Filter data
     * @returns {PROMISE}
     */
    GET_DATA: function (filter) {
      return $.ajax({
        url: CFG.requestUrl,
        type: CFG.requestType,
        dataType: CFG.requestDataType,
        data: {
          action: "get_analyticsplusalerts_data",
          secret: M.local_edwiserreports.secret,
          lang: $("html").attr("lang"),
          data: JSON.stringify(filter),
        },
      });
    },
  };

  /**
   * After Select Custom date get alerts details.
   */
  function customDateSelected() {
    var date = $(SELECTOR.DATEPICKERINPUT).val();
    var dateAlternate = $(SELECTOR.DATEPICKERINPUT)
      .next()
      .val()
      .replace("to", "-");
    var stringarr = dateAlternate.split("-");
    if (filter.dir == "rtl") {
      var startdate = stringarr[0].split(" ");
      var enddate = stringarr[1].split(" ");
      startdate = startdate[2] + " " + startdate[1] + " " + startdate[0];
      enddate = enddate[3] + " " + enddate[2] + " " + enddate[1];
      dateAlternate = enddate + "-" + startdate;
      $(SELECTOR.DATE).css({ direction: "ltr", "text-align": "right" });
      $(SELECTOR.DATEPICKERINPUT).css({
        direction: "ltr",
        "text-align": "right",
      });
    }

    $(SELECTOR.DATEPICKERINPUT).next().val(dateAlternate);

    if (!date.includes(" to ")) {
      flatpickr.clear();
      return;
    }

    $(SELECTOR.DATEITEM).removeClass("active");
    $(SELECTOR.DATEITEM + ".custom").addClass("active");
    $(SELECTOR.DATE).html(dateAlternate);

    filter.enrolment = date;
    initializeDatatable();
    common.updateTimeLabel(date);
  }

  /**
   * Initialize datable.
   */
  function initializeDatatable() {
    // Updated export filter values.
    filter.dir = $("html").attr("dir");
    $(SELECTOR.FORMFILTER).val(JSON.stringify(filter));

    common.loader.show(SELECTOR.PAGE);
    PROMISE.GET_DATA(filter)
      .done(function (response) {
        if (dataTable !== null) {
          dataTable.destroy();
          dataTable = null;
        }
        dataTable = $(SELECTOR.TABLE).DataTable({
          data: response,
          paging: true,
          deferRendering: true,
          columnDefs: [
            { className: "fixed-column", targets: 0 },
            { className: "text-left", targets: [0, 1, 2, 3, 6] },
            { className: "text-center", targets: [4, 5] },
          ],
          columns: [
            { data: "time" },
            { data: "rule" },
            { data: "learner" },
            { data: "course" },
            { data: "severity" },
            { data: "status" },
            { data: "reasons" },
            { data: "email", visible: false },
          ],
          dom: '<"edwiserreports-table"i<t><"table-pagination"p>>',
          language: {
            info: M.util.get_string("tableinfo", "local_edwiserreports"),
            infoEmpty: M.util.get_string("infoempty", "local_edwiserreports"),
            emptyTable: M.util.get_string("emptytable", "local_edwiserreports"),
            zeroRecords: M.util.get_string(
              "zerorecords",
              "local_edwiserreports"
            ),
            paginate: {
              previous: " ",
              next: " ",
            },
          },
          drawCallback: function () {
            common.stylePaginationButton(this);
            common.loader.hide(SELECTOR.PAGE);
          },
        });
        dataTable.search($(SELECTOR.SEARCH).val()).draw();
        dataTable.page.len($(SELECTOR.LENGTH).val()).draw();
      })
      .fail(function (ex) {
        Notification.exception(ex);
        common.loader.hide(SELECTOR.PAGE);
      });
  }

  /**
   * Initialize.
   */
  function init() {
    filter = JSON.parse($(SELECTOR.FORMFILTER).val());
    filter.rtl = $("html").attr("dir") == "rtl" ? 1 : 0;

    common.updateTimeLabel(filter.enrolment || "all");

    // Initialize select2.
    $(SELECTOR.PAGE).find(".singleselect").select2();
    $(SELECTOR.COURSE).select2({
      templateResult: function (state) {
        if (!state.id) {
          return state.text;
        }
        var $state = $('<span class="pl-3 d-block">' + state.text + "</span>");
        return $state;
      },
    });

    $(SELECTOR.STATUS).val(filter.status).trigger("change.select2");
    $(SELECTOR.TYPE).val(String(filter.type)).trigger("change.select2");

    // Observer course change.
    $("body").on("change", SELECTOR.COURSE, function () {
      filter.course = $(this).val();
      initializeDatatable();
    });

    // Observer status change.
    $("body").on("change", SELECTOR.STATUS, function () {
      filter.status = $(this).val();
      initializeDatatable();
    });

    // Observer type change.
    $("body").on("change", SELECTOR.TYPE, function () {
      filter.type = $(this).val();
      initializeDatatable();
    });

    // Search in table.
    $("body").on("input", SELECTOR.SEARCH, function () {
      if (!dataTable) {
        return;
      }
      dataTable.search(this.value).draw();
    });

    // Observer length change.
    $("body").on("change", SELECTOR.LENGTH, function () {
      if (!dataTable) {
        return;
      }
      dataTable.page.len(this.value).draw();
    });

    flatpickr = $(SELECTOR.DATEPICKERINPUT).flatpickr({
      mode: "range",
      altInput: true,
      altFormat: "d M Y",
      dateFormat: "Y-m-d",
      maxDate: "today",
      appendTo: $(SELECTOR.DATEPICKER).get(0),
      onOpen: function () {
        $(SELECTOR.DATEMENU).addClass("withcalendar");
      },
      onChange: function () {
        if (
          $(SELECTOR.DATEMENU).offset().left <
          $(SELECTOR.PAGE).parent().offset().left
        ) {
          $(SELECTOR.DATEMENU).css(
            "left",
            $(SELECTOR.DATEMENU).closest(".filter-selector").css("padding-left")
          );
        }
      },
      onClose: function () {
        $(SELECTOR.DATEMENU).removeClass("withcalendar");
        customDateSelected();
      },
    });

    $("body").on("click", SELECTOR.DATEITEM + ":not(.custom)", function () {
      $(SELECTOR.DATEITEM).removeClass("active");
      $(this).addClass("active");
      $(SELECTOR.DATE).html($(this).text());
      flatpickr.clear();
      filter.enrolment = $(this).data("value");
      initializeDatatable();
      common.updateTimeLabel(filter.enrolment);
    });

    initializeDatatable();
    common.handleSearchInput();

    // Handle report page capability manager.
    common.handleReportCapability();
  }

  return {
    init: function () {
      $(document).ready(function () {
        init();
      });
    },
  };
});

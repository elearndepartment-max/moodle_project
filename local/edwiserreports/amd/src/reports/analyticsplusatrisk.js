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
 * AnalyticsPlus At Risk report page.
 *
 * @package     local_edwiserreports
 * @author      Yogesh Shirsath
 * @copyright   2022 Wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define("local_edwiserreports/reports/analyticsplusatrisk", [
  "jquery",
  "core/notification",
  "local_edwiserreports/common",
  "local_edwiserreports/defaultconfig",
  "local_edwiserreports/select2",
], function ($, Notification, common, CFG) {
  /**
   * Selector.
   */
  var SELECTOR = {
    PAGE: "#analyticsplusatrisk",
    SEARCH: "#analyticsplusatrisk .table-search-input input",
    LENGTH: "#analyticsplusatrisk .length-select",
    COURSE: "#analyticsplusatrisk .course-select",
    RISKBAND: "#analyticsplusatrisk .riskband-select",
    TIMEWINDOW: "#analyticsplusatrisk .timewindow-select",
    INACTIVEDAYS: "#analyticsplusatrisk .inactivedays-select",
    INACTIVEDAYSCUSTOM: "#analyticsplusatrisk .inactivedays-custom",
    TABLE: "#analyticsplusatrisk table",
    FORMFILTER: '#analyticsplusatrisk .download-links [name="filter"]',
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
    riskband: "all",
    timewindow: 7,
    inactivedays: 7,
    dir: $("html").attr("dir"),
    rtl: $("html").attr("dir") == "rtl" ? 1 : 0,
  };

  /**
   * All promises.
   */
  var PROMISE = {
    /**
     * Get At Risk table data based on filters.
     * @param {Object} filter Filter data
     * @returns {PROMISE}
     */
    GET_DATA: function (filter) {
      return $.ajax({
        url: CFG.requestUrl,
        type: CFG.requestType,
        dataType: CFG.requestDataType,
        data: {
          action: "get_analyticsplusatrisk_data",
          secret: M.local_edwiserreports.secret,
          lang: $("html").attr("lang"),
          data: JSON.stringify(filter),
        },
      });
    },
  };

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
            { className: "text-left", targets: [0, 1, 4, 5] },
            { className: "text-center", targets: [2, 3] },
          ],
          columns: [
            { data: "learner" },
            { data: "course" },
            { data: "riskscore" },
            { data: "riskband" },
            { data: "reasons" },
            { data: "details" },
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
        dataTable.columns(0).search($(SELECTOR.SEARCH).val());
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

    $(SELECTOR.RISKBAND).val(filter.riskband).trigger("change.select2");
    $(SELECTOR.TIMEWINDOW).val(filter.timewindow).trigger("change.select2");
    if (
      $(SELECTOR.INACTIVEDAYS).find(
        'option[value="' + filter.inactivedays + '"]'
      ).length
    ) {
      $(SELECTOR.INACTIVEDAYS)
        .val(String(filter.inactivedays))
        .trigger("change.select2");
      $(SELECTOR.INACTIVEDAYSCUSTOM).prop("disabled", true).val("");
    } else {
      $(SELECTOR.INACTIVEDAYS).val("custom").trigger("change.select2");
      $(SELECTOR.INACTIVEDAYSCUSTOM)
        .prop("disabled", false)
        .val(filter.inactivedays);
    }

    // Observer course change.
    $("body").on("change", SELECTOR.COURSE, function () {
      filter.course = $(this).val();
      initializeDatatable();
    });

    // Observer risk band change.
    $("body").on("change", SELECTOR.RISKBAND, function () {
      filter.riskband = $(this).val();
      initializeDatatable();
    });

    // Observer time window change.
    $("body").on("change", SELECTOR.TIMEWINDOW, function () {
      filter.timewindow = parseInt($(this).val(), 10) || 7;
      initializeDatatable();
    });

    // Observer inactive days change.
    $("body").on("change", SELECTOR.INACTIVEDAYS, function () {
      var val = $(this).val();
      var isCustom = val === "custom";
      $(SELECTOR.INACTIVEDAYSCUSTOM).prop("disabled", !isCustom);
      if (isCustom) {
        var customVal = parseInt($(SELECTOR.INACTIVEDAYSCUSTOM).val(), 10);
        filter.inactivedays = isNaN(customVal) ? 0 : customVal;
      } else {
        filter.inactivedays = parseInt(val, 10) || 0;
      }
      initializeDatatable();
    });

    $("body").on("input", SELECTOR.INACTIVEDAYSCUSTOM, function () {
      if ($(SELECTOR.INACTIVEDAYS).val() !== "custom") {
        return;
      }
      var customVal = parseInt($(this).val(), 10);
      filter.inactivedays = isNaN(customVal) ? 0 : customVal;
      initializeDatatable();
    });

    // Search in table.
    $("body").on("input", SELECTOR.SEARCH, function () {
      dataTable.search(this.value).draw();
    });

    // Observer length change.
    $("body").on("change", SELECTOR.LENGTH, function () {
      dataTable.page.len(this.value).draw();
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

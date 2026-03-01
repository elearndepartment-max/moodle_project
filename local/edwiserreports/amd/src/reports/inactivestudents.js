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
 * Inactive Students report page.
 *
 * @package     local_edwiserreports
 * @author      Yogesh Shirsath
 * @copyright   2026 Wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define("local_edwiserreports/reports/inactivestudents", [
  "jquery",
  "core/notification",
  "local_edwiserreports/common",
  "local_edwiserreports/defaultconfig",
  "local_edwiserreports/select2",
], function ($, Notification, common, CFG) {
  /**
   * Selector
   */
  var SELECTOR = {
    PAGE: "#inactivestudents",
    SEARCH: "#inactivestudents .table-search-input input",
    LENGTH: "#inactivestudents .length-select",
    COURSE: "#inactivestudents .course-select",
    GROUP: "#inactivestudents .group-select",
    INACTIVITYDAYS: "#inactivestudents .inactivitydays-input",
    TABLE: "#inactivestudents table",
    FORMFILTER: '#inactivestudents .download-links [name="filter"]',
  };

  /**
   * Datatable object.
   */
  var dataTable = null;

  /**
   * Filter object.
   */
  var filter = {
    course: null,
    group: 0,
    enrolment: "all",
    inactivitydays: 30,
    dir: $("html").attr("dir"),
    rtl: $("html").attr("dir") == "rtl" ? 1 : 0,
  };

  /**
   * All promises.
   */
  var PROMISE = {
    /**
     * Get inactive students table data based on filters.
     * @param {Object} filter Filter data
     * @returns {PROMISE}
     */
    GET_DATA: function (filter) {
      return $.ajax({
        url: CFG.requestUrl,
        type: CFG.requestType,
        dataType: CFG.requestDataType,
        data: {
          action: "get_inactivestudents_data",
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
    common.loader.show(SELECTOR.PAGE);

    // Updated export filter values.
    filter.dir = $("html").attr("dir");
    $(SELECTOR.FORMFILTER).val(JSON.stringify(filter));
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
            { className: "text-left", targets: [0, 1] },
            { className: "text-center", targets: "_all" },
          ],
          columns: [
            { data: "learner" },
            { data: "email" },
            {
              data: "lastaccess",
              render: function (data) {
                if (data === 0 || data === null) {
                  return "-";
                }
                let rtl = $("html").attr("dir") == "rtl" ? 1 : 0;
                let format = rtl ? "yyyy MMM d" : "d MMM yyyy";
                return common.formatDate(new Date(data * 1000), format);
              },
              width: "10rem",
            },
            {
              data: "daysinactive",
              render: function (data) {
                return data === null ? "-" : data;
              },
              width: "6rem",
            },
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
   * Reload filters.
   */
  function reloadFilter(types, course) {
    common.loader.show(SELECTOR.PAGE);
    common.reloadFilter(SELECTOR.PAGE, types, 0, course, 0, function () {
      initializeDatatable();
    });
  }

  /**
   * Initialize
   */
  function init() {
    filter = JSON.parse($(SELECTOR.FORMFILTER).val());
    filter.rtl = $("html").attr("dir") == "rtl" ? 1 : 0;
    filter.inactivitydays = filter.inactivitydays
      ? parseInt(filter.inactivitydays, 10)
      : 30;

    // Initialize select2.
    $(SELECTOR.COURSE).select2({
      templateResult: function (state) {
        if (!state.id) {
          return state.text;
        }
        var $state = $('<span class="pl-3 d-block">' + state.text + "</span>");
        return $state;
      },
    });
    $(SELECTOR.PAGE).find(".singleselect").not(SELECTOR.COURSE).select2();

    // Observer course change.
    $("body").on("change", SELECTOR.COURSE, function () {
      filter.course = $(this).val();
      filter.group = 0;
      reloadFilter(["group"], filter.course);
    });

    // Observer group change.
    $("body").on("change", SELECTOR.GROUP, function () {
      filter.group = $(this).val();
      initializeDatatable();
    });

    // Observer inactivity days change.
    $("body").on("input", SELECTOR.INACTIVITYDAYS, function () {
      let value = parseInt(this.value, 10);
      filter.inactivitydays = Number.isFinite(value) && value > 0 ? value : 30;
      initializeDatatable();
    });

    // Search in table.
    $("body").on("input", SELECTOR.SEARCH, function () {
      dataTable.columns(0).search(this.value).draw();
    });

    // Observer length change.
    $("body").on("change", SELECTOR.LENGTH, function () {
      if (dataTable === null) {
        initializeDatatable();
        return;
      }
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

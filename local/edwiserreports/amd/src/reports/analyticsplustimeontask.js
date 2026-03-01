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
 * AnalyticsPlus Time on Task report page.
 *
 * @package     local_edwiserreports
 * @author      Yogesh Shirsath
 * @copyright   2022 Wisdmlabs <support@wisdmlabs.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define("local_edwiserreports/reports/analyticsplustimeontask", [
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
    PAGE: "#analyticsplustimeontask",
    SEARCH: "#analyticsplustimeontask .table-search-input input",
    LENGTH: "#analyticsplustimeontask .length-select",
    COURSE: "#analyticsplustimeontask .course-select",
    TABLE: "#analyticsplustimeontask table",
    FORMFILTER: '#analyticsplustimeontask .download-links [name="filter"]',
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
    dir: $("html").attr("dir"),
    rtl: $("html").attr("dir") == "rtl" ? 1 : 0,
  };

  /**
   * All promises.
   */
  var PROMISE = {
    /**
     * Get Time on Task table data based on filters.
     * @param {Object} filter Filter data
     * @returns {PROMISE}
     */
    GET_DATA: function (filter) {
      return $.ajax({
        url: CFG.requestUrl,
        type: CFG.requestType,
        dataType: CFG.requestDataType,
        data: {
          action: "get_analyticsplustimeontask_data",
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
            { className: "text-left", targets: [0, 1, 2] },
          ],
          columns: [
            { data: "course" },
            { data: "activehours" },
            { data: "events" },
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
    $(SELECTOR.COURSE).select2({
      templateResult: function (state) {
        if (!state.id) {
          return state.text;
        }
        var $state = $('<span class="pl-3 d-block">' + state.text + "</span>");
        return $state;
      },
    });

    // Observer course change.
    $("body").on("change", SELECTOR.COURSE, function () {
      filter.course = $(this).val();
      initializeDatatable();
    });

    // Search in table.
    $("body").on("input", SELECTOR.SEARCH, function () {
      dataTable.columns(0).search(this.value).draw();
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

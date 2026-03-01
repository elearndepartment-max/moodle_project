define(['jquery', 'core/ajax', 'core/select2'], function($, Ajax) {
    /**
     * Enhance a <select> into AJAX Select2 that searches enrolled users for a given course.
     *
     * @param {String} courseSelector CSS selector for course select (e.g. '#id_courseid')
     * @param {String} userSelector CSS selector for user select (e.g. '#id_userid')
     * @param {String} placeholder Placeholder text
     */
    function init(courseSelector, userSelector, placeholder) {
        var $course = $(courseSelector);
        var $user = $(userSelector);

        if (!$course.length || !$user.length) {
            return;
        }

        function currentCourseId() {
            var v = parseInt($course.val(), 10);
            return isNaN(v) ? 0 : v;
        }

        function buildSelect2() {
            // Destroy existing Select2 if present.
            if ($user.data('select2')) {
                $user.val(null).trigger('change');
                $user.select2('destroy');
            }

            $user.select2({
                width: 'resolve',
                placeholder: placeholder,
                allowClear: true,
                minimumInputLength: 1,
                ajax: {
                    delay: 250,
                    transport: function(params, success, failure) {
                        var cid = currentCourseId();
                        if (!cid) {
                            success({results: []});
                            return;
                        }

                        var term = (params.data && params.data.term) ? params.data.term : '';
                        var page = (params.data && params.data.page) ? (params.data.page - 1) : 0; // select2 uses 1-based page
                        if (page < 0) page = 0;

                        var req = Ajax.call([{
                            methodname: 'local_analyticsplus_user_search',
                            args: {
                                courseid: cid,
                                query: term,
                                page: page,
                                pagesize: 20
                            }
                        }])[0];

                        req.done(function(resp) {
                            success(resp);
                        }).fail(function(ex) {
                            failure(ex);
                        });
                    },
                    processResults: function(resp, params) {
                        params.page = params.page || 1;
                        return {
                            results: resp.results || [],
                            pagination: { more: !!resp.more }
                        };
                    }
                }
            });
        }

        // Build once on load.
        buildSelect2();

        // Rebuild whenever course changes (clears selected user).
        $course.on('change', function() {
            buildSelect2();
        });
    }

    return { init: init };
});

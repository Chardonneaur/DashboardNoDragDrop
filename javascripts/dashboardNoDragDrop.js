(function () {
    var SELECTOR = '#dashboardWidgetsArea > .col';
    var RETRY_DELAYS = [0, 100, 400];

    function isEnabled() {
        return !!(window.piwik && window.piwik.dashboardNoDragDropEnabled);
    }

    function disableSortable() {
        var $ = window.jQuery;

        if (!isEnabled()) {
            return;
        }

        if (!$ || !$.fn || !$.fn.sortable) {
            return;
        }

        $(SELECTOR + ":data('ui-sortable')").sortable('destroy');
    }

    function scheduleDisable() {
        RETRY_DELAYS.forEach(function (delay) {
            window.setTimeout(disableSortable, delay);
        });
    }

    function observeDashboardMutations() {
        var dashboard = document.getElementById('dashboardWidgetsArea');

        if (!dashboard || dashboard.dataset.dashboardNoDragDropObserved === '1') {
            return;
        }

        dashboard.dataset.dashboardNoDragDropObserved = '1';

        var observer = new MutationObserver(function () {
            scheduleDisable();
        });

        observer.observe(dashboard, {
            childList: true,
            subtree: true,
        });
    }

    function init() {
        if (!isEnabled()) {
            return;
        }

        scheduleDisable();
        observeDashboardMutations();
    }

    if (window.CoreHome && window.CoreHome.Matomo) {
        window.CoreHome.Matomo.on('Dashboard.Dashboard.mounted', init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());

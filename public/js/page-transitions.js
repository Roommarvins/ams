(function () {
    const BAR_ID = 'ams-page-progress';

    function ensureBar() {
        let bar = document.getElementById(BAR_ID);
        if (!bar) {
            bar = document.createElement('div');
            bar.id = BAR_ID;
            bar.setAttribute('role', 'progressbar');
            bar.setAttribute('aria-hidden', 'true');
            document.body.prepend(bar);
        }

        return bar;
    }

    function startProgress() {
        const bar = ensureBar();
        bar.classList.remove('ams-page-progress--done');
        bar.classList.add('ams-page-progress--active');
    }

    function finishProgress() {
        const bar = document.getElementById(BAR_ID);
        if (!bar) {
            return;
        }

        bar.classList.remove('ams-page-progress--active');
        bar.classList.add('ams-page-progress--done');

        window.setTimeout(function () {
            bar.classList.remove('ams-page-progress--done');
        }, 320);
    }

    document.addEventListener('click', function (event) {
        const link = event.target.closest('a[href]');
        if (!link) {
            return;
        }

        if (link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
            return;
        }

        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        try {
            const url = new URL(link.href, window.location.origin);
            if (url.origin !== window.location.origin) {
                return;
            }
        } catch (error) {
            return;
        }

        startProgress();
    });

    document.addEventListener('DOMContentLoaded', finishProgress);
    window.addEventListener('pageshow', finishProgress);
})();

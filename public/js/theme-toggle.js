(function () {
    'use strict';

    var storageKey = 'ams-theme';
    var root = document.documentElement;
    var themeColorMeta = document.querySelector('meta[name="theme-color"]');

    function systemPrefersDark() {
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    }

    function getStoredTheme() {
        return localStorage.getItem(storageKey);
    }

    function resolveTheme(stored) {
        if (stored === 'light' || stored === 'dark') {
            return stored;
        }

        return systemPrefersDark() ? 'dark' : 'light';
    }

    function updateThemeColor(theme) {
        if (!themeColorMeta) {
            themeColorMeta = document.createElement('meta');
            themeColorMeta.setAttribute('name', 'theme-color');
            document.head.appendChild(themeColorMeta);
        }

        themeColorMeta.setAttribute('content', theme === 'dark' ? '#111827' : '#ffffff');
    }

    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        updateThemeColor(theme);
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            var isDark = theme === 'dark';
            button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
            var label = button.querySelector('[data-theme-toggle-label]');
            if (label) {
                label.textContent = isDark ? 'Light mode' : 'Dark mode';
            }
        });
    }

    applyTheme(resolveTheme(getStoredTheme()));

    document.addEventListener('click', function (event) {
        var toggle = event.target.closest('[data-theme-toggle]');
        if (!toggle) {
            return;
        }

        var nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        localStorage.setItem(storageKey, nextTheme);
        applyTheme(nextTheme);
    });

    if (window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
            if (!getStoredTheme()) {
                applyTheme(resolveTheme(null));
            }
        });
    }
})();

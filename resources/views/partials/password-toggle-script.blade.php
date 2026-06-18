<script>
    (function () {
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const wrap = button.closest('.auth-password-wrap');
                if (!wrap) {
                    return;
                }

                const input = wrap.querySelector('input[type="password"], input[type="text"]');
                if (!input) {
                    return;
                }

                const showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';

                const showIcon = button.querySelector('.auth-password-icon-show');
                const hideIcon = button.querySelector('.auth-password-icon-hide');

                if (showIcon) {
                    showIcon.hidden = !showing;
                }
                if (hideIcon) {
                    hideIcon.hidden = showing;
                }

                button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
                button.setAttribute('title', showing ? 'Show password' : 'Hide password');
            });
        });
    })();
</script>

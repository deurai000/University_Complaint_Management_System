
document.addEventListener('DOMContentLoaded', function () {

    const menu = document.querySelector('.site-menu');
    if (menu) {
        menu.addEventListener('pointerenter', function (event) {
            if (event.pointerType === 'mouse') menu.open = true;
        });
        menu.addEventListener('pointerleave', function (event) {
            if (event.pointerType === 'mouse') menu.open = false;
        });
        menu.querySelector('summary').addEventListener('click', function (event) {
            if (event.pointerType === 'mouse' && menu.open) event.preventDefault();
        });
    }

    document.querySelectorAll('input[type="password"]').forEach(function (field) {
        const wrapper = document.createElement('div');
        wrapper.className = 'password-field';
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'password-toggle';
        toggle.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' +
            '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>' +
            '<circle cx="12" cy="12" r="2.5"/>' +
            '<path class="password-eye-slash" d="m4 4 16 16"/>' +
            '</svg>';
        const label = (field.labels?.[0]?.textContent || field.name.replaceAll('_', ' ')).trim();
        const updateToggle = function () {
            const action = field.type === 'password' ? 'Show' : 'Hide';
            toggle.setAttribute('aria-label', action + ' ' + label);
            toggle.classList.toggle('is-visible', field.type === 'text');
        };
        updateToggle();
        toggle.addEventListener('click', function () {
            field.type = field.type === 'password' ? 'text' : 'password';
            updateToggle();
        });
        field.before(wrapper);
        wrapper.append(field, toggle);
    });

    // Confirmation before important actions

    const confirmButtons =
        document.querySelectorAll('[data-confirm]');

    confirmButtons.forEach(function (button) {

        button.addEventListener('click', function (event) {

            const message =
                button.getAttribute('data-confirm');

            if (!confirm(message)) {

                event.preventDefault();

            }

        });

    });

});

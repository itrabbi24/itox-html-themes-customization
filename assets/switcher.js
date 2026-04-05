(function () {
    'use strict';

    const html = document.documentElement;
    const storageKey = 'itox_switcher';

    function applyState(state) {
        html.setAttribute('data-theme-mode', state.theme || 'light');
        html.setAttribute('data-header-styles', state.header || 'light');
        html.setAttribute('data-menu-styles', state.menu || 'dark');
        html.setAttribute('data-width', state.width || 'fullwidth');
        document.body.classList.toggle('custom-dark-mode', (state.theme || 'light') === 'dark');
    }

    function readState() {
        try {
            return JSON.parse(localStorage.getItem(storageKey) || '{}');
        } catch (error) {
            return {};
        }
    }

    function saveState(state) {
        localStorage.setItem(storageKey, JSON.stringify(state));
    }

    const initialState = Object.assign({
        theme: 'light',
        header: 'light',
        menu: 'dark',
        width: 'fullwidth'
    }, readState());

    applyState(initialState);

    document.querySelectorAll('.switcher-action').forEach((button) => {
        button.addEventListener('click', () => {
            const state = Object.assign({}, readState());
            state[button.dataset.switchTarget] = button.dataset.switchValue;
            saveState(state);
            applyState(state);
        });
    });

    const resetButton = document.getElementById('switcher-reset');
    if (resetButton) {
        resetButton.addEventListener('click', () => {
            const state = {
                theme: 'light',
                header: 'light',
                menu: 'dark',
                width: 'fullwidth'
            };
            saveState(state);
            applyState(state);
        });
    }
})();


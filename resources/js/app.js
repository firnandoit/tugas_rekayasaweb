import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.toast = function (message, type = 'success') {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
};

Alpine.start();

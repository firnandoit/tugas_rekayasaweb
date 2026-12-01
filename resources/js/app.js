import Alpine from 'alpinejs';
import { initPreloader } from './preloader';

window.Alpine = Alpine;

window.toast = function (message, type = 'success') {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
};

const boot = () => {
    initPreloader();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}

Alpine.start();

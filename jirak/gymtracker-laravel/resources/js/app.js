import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Chart.js se načte jen na stránkách, které graf mají.
if (document.querySelector('canvas[data-chart]')) {
    import('./charts.js');
}

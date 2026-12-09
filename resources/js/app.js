import 'flowbite';
import Chart from 'chart.js/auto';
import Alpine from 'alpinejs';

window.Chart = Chart;
window.Alpine = Alpine;

Alpine.start();

const isDarkPreferred = () =>
    localStorage.getItem('color-theme') === 'dark' ||
    (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);

const syncThemeIcons = (isDark) => {
    document.querySelectorAll('[data-theme-toggle-dark-icon]').forEach((icon) => {
        icon.classList.toggle('hidden', isDark);
    });
    document.querySelectorAll('[data-theme-toggle-light-icon]').forEach((icon) => {
        icon.classList.toggle('hidden', !isDark);
    });
};

const applyTheme = (isDark) => {
    document.documentElement.classList.toggle('dark', isDark);
    syncThemeIcons(isDark);
};

applyTheme(isDarkPreferred());

document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const nextIsDark = !document.documentElement.classList.contains('dark');
        localStorage.setItem('color-theme', nextIsDark ? 'dark' : 'light');
        applyTheme(nextIsDark);
    });
});

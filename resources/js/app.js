import './bootstrap';

import Alpine from 'alpinejs';

// Initialize dark mode before Alpine starts to prevent flash
const isDark = localStorage.getItem('color-theme') === 'dark' || 
    (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);

if (isDark) {
    document.documentElement.classList.add('dark');
}

window.Alpine = Alpine;

Alpine.store('darkMode', {
    dark: isDark,

    toggle() {
        this.dark = !this.dark;
        this.update();
    },

    update() {
        if (this.dark) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
        }
    }
});

Alpine.start();

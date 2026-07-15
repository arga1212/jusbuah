import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.store('sidebar', {
    open: localStorage.getItem('sidebar_open') !== 'false',
    mobileOpen: false,
    toggle() {
        this.open = !this.open;
        localStorage.setItem('sidebar_open', this.open);
    },
    close() {
        this.open = false;
        localStorage.setItem('sidebar_open', 'false');
    },
    toggleMobile() {
        this.mobileOpen = !this.mobileOpen;
    },
    closeMobile() {
        this.mobileOpen = false;
    },
});

Alpine.start();

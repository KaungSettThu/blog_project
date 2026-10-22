import Alpine from 'alpinejs';

const readPreference = (key) => {
    try { return localStorage.getItem(key) === 'true'; } catch { return false; }
};
const savePreference = (key, value) => {
    try { localStorage.setItem(key, String(value)); } catch { /* Storage may be disabled. */ }
};

Alpine.data('adminLayout', () => ({
    desktop: window.matchMedia('(min-width: 1024px)').matches,
    mobileOpen: false,
    collapsed: readPreference('blog.admin.collapsed'),
    darkMode: readPreference('blog.admin.darkMode'),
    userOpen: false,
    init() {
        this.$watch('darkMode', (value) => {
            document.documentElement.classList.toggle('dark', value);
            savePreference('blog.admin.darkMode', value);
        });
        this.$watch('collapsed', (value) => savePreference('blog.admin.collapsed', value));
        this.$watch('mobileOpen', (value) => {
            document.body.classList.toggle('overflow-hidden', value);
            if (value) this.$nextTick(() => this.$refs.closeSidebar.focus());
        });
    },
    toggleSidebar() {
        if (this.desktop) this.collapsed = !this.collapsed;
        else this.mobileOpen = !this.mobileOpen;
    },
    closeSidebar() {
        this.mobileOpen = false;
        this.$refs.sidebarToggle.focus();
    },
}));

Alpine.data('imagePreview', (existing = '') => ({
    preview: existing,
    objectUrl: null,
    update(event) {
        if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
        const file = event.target.files[0];
        this.objectUrl = file?.type.startsWith('image/') ? URL.createObjectURL(file) : null;
        this.preview = this.objectUrl || existing;
    },
    destroy() {
        if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
    },
}));

window.Alpine = Alpine;
Alpine.start();

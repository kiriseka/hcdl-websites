import Alpine from 'alpinejs';

/**
 * Full-screen photo viewer with keyboard and swipe navigation.
 */
Alpine.data('lightbox', (photos = []) => ({
    photos,
    index: null,
    touchStartX: null,

    get isOpen() {
        return this.index !== null;
    },

    get current() {
        return this.isOpen ? this.photos[this.index] : null;
    },

    open(index) {
        this.index = index;
        document.body.classList.add('overflow-hidden');
    },

    close() {
        this.index = null;
        document.body.classList.remove('overflow-hidden');
    },

    next() {
        this.index = (this.index + 1) % this.photos.length;
    },

    previous() {
        this.index = (this.index - 1 + this.photos.length) % this.photos.length;
    },

    onKeydown(event) {
        if (!this.isOpen) {
            return;
        }

        if (event.key === 'Escape') this.close();
        if (event.key === 'ArrowRight') this.next();
        if (event.key === 'ArrowLeft') this.previous();
    },

    onTouchStart(event) {
        this.touchStartX = event.changedTouches[0].clientX;
    },

    onTouchEnd(event) {
        const distance = event.changedTouches[0].clientX - this.touchStartX;

        if (Math.abs(distance) > 50) {
            distance < 0 ? this.next() : this.previous();
        }
    },
}));

/**
 * Client-side search and year filter for publication lists.
 */
Alpine.data('publicationFilter', () => ({
    query: '',
    year: '',

    matches(element) {
        const text = element.dataset.search ?? '';
        const year = element.dataset.year ?? '';

        return (this.year === '' || this.year === year) && (this.query === '' || text.includes(this.query.trim().toLowerCase()));
    },

    hasResults() {
        return [...this.$root.querySelectorAll('[data-search]')].some((element) => this.matches(element));
    },

    reset() {
        this.query = '';
        this.year = '';
    },
}));

window.Alpine = Alpine;
Alpine.start();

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
 * Client-side search and year filter for publication lists, with the category in view highlighted.
 */
Alpine.data('publicationFilter', () => ({
    query: '',
    year: '',
    active: null,

    init() {
        const categories = this.$root.querySelectorAll('[data-category]');

        if (categories.length === 0 || !('IntersectionObserver' in window)) {
            return;
        }

        this.active = categories[0].id;

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        this.active = entry.target.id;
                    }
                });
            },
            { rootMargin: '-30% 0px -60% 0px' },
        );

        categories.forEach((category) => observer.observe(category));
    },

    matches(element) {
        const text = element.dataset.search ?? '';
        const year = element.dataset.year ?? '';

        return (this.year === '' || this.year === year) && (this.query === '' || text.includes(this.query.trim().toLowerCase()));
    },

    hasResultsIn(container) {
        return [...container.querySelectorAll('[data-search]')].some((element) => this.matches(element));
    },

    hasResults() {
        return this.hasResultsIn(this.$root);
    },

    reset() {
        this.query = '';
        this.year = '';
    },
}));

/**
 * Fade sections in as they scroll into view. Elements opt in with a data-reveal attribute.
 */
function revealOnScroll() {
    const elements = document.querySelectorAll('[data-reveal]');

    if (!('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('is-visible'));

        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -10% 0px' },
    );

    elements.forEach((element) => observer.observe(element));
}

revealOnScroll();

window.Alpine = Alpine;
Alpine.start();

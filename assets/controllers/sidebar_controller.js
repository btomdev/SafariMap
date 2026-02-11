import { Controller } from '@hotwired/stimulus';

/*
 * Sidebar Controller - Interactive Day Selection with Expandable Cards
 * Handles floating panel toggle, day card expand/collapse, and communication with map
 */
export default class extends Controller {
    static targets = ['sidebar', 'toggle', 'card', 'cardContainer', 'container'];

    connect() {
        this.isCollapsed = false;
        this.currentDayCard = null;
        this.expandedCard = null;
        this._setupWildlifeTagScroll();
        this._setupGalleries();
    }

    toggle(event) {
        event.preventDefault();
        this.isCollapsed = !this.isCollapsed;

        if (this.isCollapsed) {
            this.sidebarTarget.classList.add('collapsed');
        } else {
            this.sidebarTarget.classList.remove('collapsed');
        }
    }

    selectDay(event) {
        const card = event.currentTarget;
        const dayNumber = parseInt(card.dataset.day);
        const lat = parseFloat(card.dataset.lat);
        const lng = parseFloat(card.dataset.lng);

        // Update active card state
        this.updateActiveCard(card);

        // Toggle expand/collapse
        this.toggleCardExpand(card);

        // Dispatch event for map controller
        this.dispatch('daySelected', {
            detail: { dayNumber, lat, lng }
        });

        // Get the map controller and call selectDay
        const mapController = this.application.getControllerForElementAndIdentifier(
            document.querySelector('[data-controller~="map"]'),
            'map'
        );

        if (mapController) {
            mapController.selectDay(dayNumber);
        }

        // Scroll card into view
        this.scrollCardIntoView(card);
    }

    highlightDay(event) {
        const card = event.currentTarget;
        const dayNumber = parseInt(card.dataset.day);

        const mapController = this.application.getControllerForElementAndIdentifier(
            document.querySelector('[data-controller~="map"]'),
            'map'
        );

        if (mapController) {
            mapController.highlightMarker(dayNumber);
        }
    }

    unhighlightDay(event) {
        const card = event.currentTarget;
        const dayNumber = parseInt(card.dataset.day);

        const mapController = this.application.getControllerForElementAndIdentifier(
            document.querySelector('[data-controller~="map"]'),
            'map'
        );

        if (mapController) {
            mapController.unhighlightMarker(dayNumber);
        }
    }

    toggleCardExpand(card) {
        // If clicking the already expanded card, collapse it
        if (this.expandedCard === card) {
            card.classList.remove('expanded');
            this.expandedCard = null;
            return;
        }

        // Collapse previously expanded card
        if (this.expandedCard) {
            this.expandedCard.classList.remove('expanded');
        }

        // Expand the new card
        card.classList.add('expanded');
        this.expandedCard = card;
    }

    updateActiveCard(selectedCard) {
        // Remove active class from all cards
        this.cardTargets.forEach(card => {
            card.classList.remove('active');
        });

        // Add active class to selected card
        selectedCard.classList.add('active');
        this.currentDayCard = selectedCard;
    }

    scrollCardIntoView(card) {
        const container = this.cardContainerTarget;

        // Wait for the expand animation to complete before scrolling
        setTimeout(() => {
            // Calculate card position relative to the scroll container
            const containerRect = container.getBoundingClientRect();
            const cardRect = card.getBoundingClientRect();
            const scrollOffset = cardRect.top - containerRect.top + container.scrollTop;

            container.scrollTo({
                top: scrollOffset - 8,
                behavior: 'smooth'
            });
        }, 400);
    }

    // Wildlife tag hover scroll: measures real overflow and animates text-indent
    _setupWildlifeTagScroll() {
        this.element.addEventListener('mouseover', (e) => {
            const tag = e.target.closest('.wildlife-tag');
            if (!tag || tag._scrolling) return;

            const overflow = tag.scrollWidth - tag.clientWidth;
            if (overflow <= 0) return;

            tag._scrolling = true;
            tag.classList.add('scrolling');

            // Duration proportional to overflow: ~50px/s, min 0.8s
            const duration = Math.max(0.8, overflow / 50);

            // Force reflow so browser registers the starting state
            tag.style.transition = 'none';
            tag.style.textIndent = '0px';
            tag.getBoundingClientRect();

            // Phase 1: scroll left
            tag.style.transition = `text-indent ${duration}s ease-in-out`;
            tag.style.textIndent = `-${overflow}px`;

            const onScrolled = () => {
                tag.removeEventListener('transitionend', onScrolled);
                if (!tag._scrolling) return;

                // Pause briefly at the end
                setTimeout(() => {
                    if (!tag._scrolling) return;

                    // Phase 2: scroll back
                    tag.style.transition = `text-indent ${duration}s ease-in-out`;
                    tag.style.textIndent = '0px';

                    const onBack = () => {
                        tag.removeEventListener('transitionend', onBack);
                        this._resetTag(tag);
                    };
                    tag.addEventListener('transitionend', onBack);
                }, 400);
            };
            tag.addEventListener('transitionend', onScrolled);
        });

        this.element.addEventListener('mouseout', (e) => {
            const tag = e.target.closest('.wildlife-tag');
            if (!tag) return;
            if (tag.contains(e.relatedTarget)) return;
            this._resetTag(tag);
        });
    }

    _resetTag(tag) {
        tag._scrolling = false;
        tag.classList.remove('scrolling');
        tag.style.transition = '';
        tag.style.textIndent = '';
    }

    // Gallery: sync dots with horizontal scroll and enable dot click navigation
    _setupGalleries() {
        this.element.addEventListener('scroll', (e) => {
            const track = e.target.closest('.detail-gallery-track');
            if (!track) return;

            const gallery = track.closest('.detail-gallery');
            if (!gallery) return;

            const slides = track.querySelectorAll('.detail-gallery-slide');
            const dots = gallery.querySelectorAll('.detail-gallery-dot');
            if (slides.length === 0 || dots.length === 0) return;

            const scrollLeft = track.scrollLeft;
            const slideWidth = slides[0].offsetWidth;
            const activeIndex = Math.round(scrollLeft / slideWidth);

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === activeIndex);
            });
        }, true);

        this.element.addEventListener('click', (e) => {
            const dot = e.target.closest('.detail-gallery-dot');
            if (!dot) return;

            const index = parseInt(dot.dataset.index);
            const gallery = dot.closest('.detail-gallery');
            const track = gallery.querySelector('.detail-gallery-track');
            const slide = track.querySelectorAll('.detail-gallery-slide')[index];

            if (slide) {
                track.scrollTo({
                    left: slide.offsetLeft,
                    behavior: 'smooth'
                });
            }
        });
    }

    // Public method to select day from external sources (e.g., map marker click)
    selectDayByNumber(dayNumber) {
        const card = this.cardTargets.find(c => parseInt(c.dataset.day) === dayNumber);
        if (card) {
            this.updateActiveCard(card);

            // Collapse previous and expand new
            if (this.expandedCard && this.expandedCard !== card) {
                this.expandedCard.classList.remove('expanded');
            }
            card.classList.add('expanded');
            this.expandedCard = card;

            this.scrollCardIntoView(card);
        }
    }
}

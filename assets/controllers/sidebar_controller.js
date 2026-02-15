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
        const card = event.currentTarget.closest('.day-card');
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

        // On mobile, expand bottom sheet to half if peeked
        this._expandBottomSheetIfPeeked();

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

    // Gallery: sync dots with horizontal scroll, dot click, and arrow navigation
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

        // Dot navigation
        this.element.addEventListener('click', (e) => {
            const dot = e.target.closest('.detail-gallery-dot');
            if (dot) {
                const gallery = dot.closest('.detail-gallery');
                const index = parseInt(dot.dataset.index);
                const track = gallery.querySelector('.detail-gallery-track');
                const slide = track.querySelectorAll('.detail-gallery-slide')[index];
                if (slide) {
                    track.scrollTo({ left: slide.offsetLeft, behavior: 'smooth' });
                }
                return;
            }

            // Arrow navigation
            const arrow = e.target.closest('.detail-gallery-arrow');
            if (arrow) {
                const gallery = arrow.closest('.detail-gallery');
                const track = gallery.querySelector('.detail-gallery-track');
                const slides = track.querySelectorAll('.detail-gallery-slide');
                if (slides.length === 0) return;

                const slideWidth = slides[0].offsetWidth;
                const currentIndex = Math.round(track.scrollLeft / slideWidth);
                const isPrev = arrow.classList.contains('detail-gallery-prev');
                const nextIndex = isPrev
                    ? (currentIndex - 1 + slides.length) % slides.length
                    : (currentIndex + 1) % slides.length;

                track.scrollTo({ left: slides[nextIndex].offsetLeft, behavior: 'smooth' });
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

            // On mobile, expand bottom sheet to half if peeked
            this._expandBottomSheetIfPeeked();

            this.scrollCardIntoView(card);
        }
    }

    _getBottomSheetController() {
        const el = document.querySelector('[data-controller~="bottom-sheet"]');
        if (!el) return null;

        return this.application.getControllerForElementAndIdentifier(el, 'bottom-sheet');
    }

    _expandBottomSheetIfPeeked() {
        const bottomSheet = this._getBottomSheetController();
        if (bottomSheet && bottomSheet.currentState === 'peek') {
            bottomSheet.half();
        }
    }
}

import { Controller } from '@hotwired/stimulus';

/*
 * Bottom Sheet Controller - Mobile Touch Gestures
 * Handles swipe/touch interactions for the mobile bottom sheet panel.
 * States: peek (handle only ~100px), half (50%), full (nearly full screen)
 */
export default class extends Controller {
    static targets = ['sheet', 'handle'];
    static values = {
        peekHeight: { type: Number, default: 100 },
        breakpoint: { type: Number, default: 768 }
    };

    connect() {
        this._isMobileActive = false;
        this._state = 'half';
        this._startY = 0;
        this._startTranslate = 0;
        this._sheetHeight = 0;
        this._startTime = 0;
        this._boundResize = this._onResize.bind(this);

        window.addEventListener('resize', this._boundResize);
        this._checkMobile();
    }

    disconnect() {
        window.removeEventListener('resize', this._boundResize);
        this._removeTouchListeners();
        this._clearStates();
    }

    // --- Public methods ---

    peek() {
        this._setState('peek');
    }

    half() {
        this._setState('half');
    }

    full() {
        this._setState('full');
    }

    get currentState() {
        return this._state;
    }

    // --- Private: mobile detection & resize ---

    _onResize() {
        this._checkMobile();
    }

    _checkMobile() {
        const wasMobile = this._isMobileActive;
        const isDesktopDevice = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        const isMobile = !isDesktopDevice && window.innerWidth < this.breakpointValue;

        if (isMobile && !wasMobile) {
            this._isMobileActive = true;
            this._setupTouchListeners();
            this._setState('half');
        } else if (!isMobile && wasMobile) {
            this._isMobileActive = false;
            this._removeTouchListeners();
            this._clearStates();
        }
    }

    // --- Private: touch listeners ---

    _setupTouchListeners() {
        if (!this.hasHandleTarget) return;

        this._boundTouchStart = this._onTouchStart.bind(this);
        this._boundTouchMove = this._onTouchMove.bind(this);
        this._boundTouchEnd = this._onTouchEnd.bind(this);
        this._boundHandleClick = this._onHandleClick.bind(this);

        this.handleTarget.addEventListener('touchstart', this._boundTouchStart, { passive: true });
        this.handleTarget.addEventListener('touchmove', this._boundTouchMove, { passive: false });
        this.handleTarget.addEventListener('touchend', this._boundTouchEnd, { passive: true });
        this.handleTarget.addEventListener('click', this._boundHandleClick);
    }

    _removeTouchListeners() {
        if (!this.hasHandleTarget) return;

        if (this._boundTouchStart) {
            this.handleTarget.removeEventListener('touchstart', this._boundTouchStart);
            this.handleTarget.removeEventListener('touchmove', this._boundTouchMove);
            this.handleTarget.removeEventListener('touchend', this._boundTouchEnd);
            this.handleTarget.removeEventListener('click', this._boundHandleClick);
        }
    }

    // --- Private: touch handlers ---

    _onTouchStart(event) {
        this._startY = event.touches[0].clientY;
        this._startTime = Date.now();
        this._sheetHeight = window.innerHeight;

        const rect = this.sheetTarget.getBoundingClientRect();
        this._startTranslate = rect.top;

        this.sheetTarget.style.transition = 'none';
    }

    _onTouchMove(event) {
        event.preventDefault();

        const currentY = event.touches[0].clientY;
        const deltaY = currentY - this._startY;

        const maxTranslate = this._sheetHeight - this.peekHeightValue;
        const minTranslate = 20;
        let newTranslate = this._startTranslate + deltaY;

        // Resistance at bounds
        if (newTranslate < minTranslate) {
            newTranslate = minTranslate + (newTranslate - minTranslate) * 0.3;
        } else if (newTranslate > maxTranslate) {
            newTranslate = maxTranslate + (newTranslate - maxTranslate) * 0.3;
        }

        this.sheetTarget.style.transform = `translateY(${newTranslate}px)`;
    }

    _onTouchEnd(event) {
        const endY = event.changedTouches[0].clientY;
        const deltaY = endY - this._startY;
        const elapsed = Date.now() - this._startTime;
        const velocity = deltaY / elapsed;

        // Remove inline styles so CSS class transitions take over
        this.sheetTarget.style.transform = '';
        this.sheetTarget.style.transition = '';

        const rect = this.sheetTarget.getBoundingClientRect();
        const positionPercent = rect.top / this._sheetHeight;

        // Snap to nearest state based on velocity and position
        if (velocity > 0.5 || positionPercent > 0.75) {
            this._setState('peek');
        } else if (velocity < -0.5 || positionPercent < 0.25) {
            this._setState('full');
        } else {
            this._setState('half');
        }
    }

    _onHandleClick() {
        if (this._state === 'peek') {
            this._setState('half');
        } else {
            this._setState('peek');
        }
    }

    // --- Private: state management ---

    _setState(state) {
        if (!this.hasSheetTarget) return;

        this.sheetTarget.classList.remove('panel--peek', 'panel--half', 'panel--full');
        this.sheetTarget.classList.add(`panel--${state}`);
        this._state = state;

        // Prevent background scroll when sheet is half or full
        if (state === 'peek') {
            document.body.style.overscrollBehavior = '';
        } else {
            document.body.style.overscrollBehavior = 'contain';
        }

        this.dispatch('stateChanged', { detail: { state } });
    }

    _clearStates() {
        if (!this.hasSheetTarget) return;

        this.sheetTarget.classList.remove('panel--peek', 'panel--half', 'panel--full');
        this.sheetTarget.style.transform = '';
        document.body.style.overscrollBehavior = '';
    }
}
import { Controller } from '@hotwired/stimulus';

/*
 * Panel Controller - Tab Switching & Section Collapsing
 * Handles navigation between info panels and toggling collapsible sections
 */
export default class extends Controller {
    static targets = ['tab', 'content', 'title', 'subtitle'];

    connect() {
        this.activeTab = this.tabTargets.find(tab =>
            tab.classList.contains('panel-tab--active')
        );
    }

    switchTab(event) {
        event.preventDefault();
        const clickedTab = event.currentTarget;
        const panelId = clickedTab.dataset.panelId;

        // Deactivate all tabs
        this.tabTargets.forEach(tab => {
            tab.classList.remove('panel-tab--active');
        });

        // Hide all panel contents
        this.contentTargets.forEach(content => {
            content.classList.remove('panel-content--active');
        });

        // Activate clicked tab
        clickedTab.classList.add('panel-tab--active');
        this.activeTab = clickedTab;

        // Show matching panel content
        const targetContent = this.contentTargets.find(
            content => content.dataset.panelId === panelId
        );
        if (targetContent) {
            targetContent.classList.add('panel-content--active');
        }

        // Update header title and subtitle
        const title = clickedTab.dataset.panelTitle;
        const subtitle = clickedTab.dataset.panelSubtitle;

        if (this.hasTitleTarget && title) {
            this.titleTarget.textContent = title;
        }
        if (this.hasSubtitleTarget && subtitle) {
            this.subtitleTarget.textContent = subtitle;
        }

        // On mobile, expand bottom sheet to half if peeked
        if (this._isMobile()) {
            const el = document.querySelector('[data-controller~="bottom-sheet"]');
            if (el) {
                const bottomSheet = this.application.getControllerForElementAndIdentifier(el, 'bottom-sheet');
                if (bottomSheet && bottomSheet.currentState === 'peek') {
                    bottomSheet.half();
                }
            }
        }
    }

    _isMobile() {
        return window.innerWidth < 768;
    }

    toggleSection(event) {
        event.preventDefault();
        const section = event.currentTarget.closest('.info-section');

        if (section) {
            section.classList.toggle('info-section--expanded');
        }
    }
}

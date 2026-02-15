import { Controller } from '@hotwired/stimulus';

/*
 * Map Controller - Leaflet.js Integration
 * Handles interactive map with markers, popups, route lines,
 * and bidirectional sync with sidebar panel
 */
export default class extends Controller {
    static targets = ['map', 'sidebar'];

    connect() {
        this.markers = [];
        this.currentMarker = null;
        this.routeLines = [];

        // Get safari days data from script tag
        const dataScript = document.getElementById('safari-data');
        if (dataScript) {
            this.safariDays = JSON.parse(dataScript.textContent);
        } else {
            console.error('Safari data not found');
            return;
        }

        // Initialize map when Leaflet is loaded
        if (typeof L !== 'undefined') {
            this.initializeMap();
        } else {
            const checkLeaflet = setInterval(() => {
                if (typeof L !== 'undefined') {
                    clearInterval(checkLeaflet);
                    this.initializeMap();
                }
            }, 100);
        }
    }

    disconnect() {
        if (this.map) {
            this.map.remove();
        }
    }

    initializeMap() {
        this.map = L.map(this.mapTarget, {
            center: [-3.5, 35.5],
            zoom: 7,
            zoomControl: true,
            scrollWheelZoom: true,
            dragging: true,
            touchZoom: true
        });

        // Add CartoDB Voyager tiles
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(this.map);

        // Add markers and routes
        this.addMarkersAndRoutes();

        // Fit bounds to show all markers
        if (this.markers.length > 0) {
            const group = L.featureGroup(this.markers);
            this.map.fitBounds(group.getBounds().pad(0.1));
        }

        // Listen for bottom sheet state changes to invalidate map size
        this.element.addEventListener('bottom-sheet:stateChanged', () => {
            setTimeout(() => this.map.invalidateSize(), 350);
        });
    }

    addMarkersAndRoutes() {
        const offsets = this.computeMarkerOffsets();

        this.safariDays.forEach((day, index) => {
            const offset = offsets[index] || { lat: 0, lng: 0 };
            const displayLat = day.location.latitude + offset.lat;
            const displayLng = day.location.longitude + offset.lng;

            // Create custom div icon
            const markerIcon = L.divIcon({
                className: 'safari-marker-container',
                html: `<div class="safari-marker" data-day="${day.day}">${day.day}</div>`,
                iconSize: [44, 44],
                iconAnchor: [22, 22],
                popupAnchor: [0, -22]
            });

            // Create marker
            const marker = L.marker([displayLat, displayLng], {
                icon: markerIcon,
                zIndexOffset: (this.safariDays.length - index) * 100
            }).addTo(this.map);

            marker.dayData = day;
            marker.dayNumber = day.day;

            // Create popup content
            const popupContent = this.createPopupContent(day);
            marker.bindPopup(popupContent, {
                maxWidth: 320,
                className: 'safari-popup-wrapper'
            });

            // Click handler: select day + sync with sidebar
            marker.on('click', () => {
                this.selectDay(day.day);
                this.syncSidebar(day.day);
                this._expandBottomSheetIfPeeked();
            });

            this.markers.push(marker);

            // Draw route line to next day
            if (index < this.safariDays.length - 1) {
                const nextDay = this.safariDays[index + 1];

                if (day.location.latitude !== nextDay.location.latitude || day.location.longitude !== nextDay.location.longitude) {
                    const routeLine = L.polyline([
                        [day.location.latitude, day.location.longitude],
                        [nextDay.location.latitude, nextDay.location.longitude]
                    ], {
                        color: '#C4A35A',
                        weight: 3,
                        opacity: 0.7,
                        dashArray: '8, 8',
                        lineCap: 'round'
                    }).addTo(this.map);

                    this.routeLines.push(routeLine);
                }
            }
        });
    }

    createPopupContent(day) {
        let content = `
            <div class="safari-popup">
                <div class="safari-popup-header">
                    <div class="safari-popup-number">${day.day}</div>
                    <h3 class="safari-popup-title">${day.title}</h3>
                </div>
                <div class="safari-popup-info">
        `;

        if (day.travel.distance > 0) {
            content += `
                <div class="safari-popup-row">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                    <span><span class="safari-popup-label">Distance:</span> ${day.travel.distance} km</span>
                </div>
            `;
        }

        if (day.accommodation) {
            content += `
                <div class="safari-popup-row">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>${day.accommodation}</span>
                </div>
            `;
        }

        content += `
                </div>
            </div>
        `;

        return content;
    }

    selectDay(dayNumber) {
        const day = this.safariDays.find(d => d.day === dayNumber);
        if (!day) return;

        // Find the marker for this specific day
        const marker = this.markers.find(m => m.dayNumber === dayNumber);

        // Center map on the marker's actual display position (with offset)
        if (marker) {
            const latlng = marker.getLatLng();
            this.map.flyTo(latlng, 10, {
                duration: 0.8,
                easeLinearity: 0.25
            });

            // Bring marker to front and open its popup
            marker.setZIndexOffset(10000);
            marker.openPopup();

            // Reset z-index of other markers
            this.markers.forEach(m => {
                if (m.dayNumber !== dayNumber) {
                    m.setZIndexOffset((this.safariDays.length - this.safariDays.findIndex(d => d.day === m.dayNumber)) * 100);
                }
            });
        }

        // Update active marker
        this.updateActiveMarker(dayNumber);
    }

    // Sync sidebar panel: highlight + expand the corresponding card
    syncSidebar(dayNumber) {
        const sidebarController = this.application.getControllerForElementAndIdentifier(
            document.querySelector('[data-controller~="sidebar"]'),
            'sidebar'
        );

        if (sidebarController) {
            sidebarController.selectDayByNumber(dayNumber);
        }
    }

    highlightMarker(dayNumber) {
        const markerElement = document.querySelector(`.safari-marker[data-day="${dayNumber}"]`);
        if (markerElement) {
            markerElement.classList.add('highlighted');
        }
    }

    unhighlightMarker(dayNumber) {
        const markerElement = document.querySelector(`.safari-marker[data-day="${dayNumber}"]`);
        if (markerElement) {
            markerElement.classList.remove('highlighted');
        }
    }

    updateActiveMarker(dayNumber) {
        // Remove previous active state
        document.querySelectorAll('.safari-marker').forEach(marker => {
            marker.classList.remove('active');
        });

        // Add active state to selected marker
        const markerElement = document.querySelector(`.safari-marker[data-day="${dayNumber}"]`);
        if (markerElement) {
            markerElement.classList.add('active');
        }
    }

    _expandBottomSheetIfPeeked() {
        const el = document.querySelector('[data-controller~="bottom-sheet"]');
        if (!el) return;

        const bottomSheet = this.application.getControllerForElementAndIdentifier(el, 'bottom-sheet');
        if (bottomSheet && bottomSheet.currentState === 'peek') {
            bottomSheet.half();
        }
    }

    computeMarkerOffsets() {
        const offsets = {};
        const groups = {};
        const radius = 0.025;

        // Group days by coordinates
        this.safariDays.forEach((day, index) => {
            const key = `${day.location.latitude},${day.location.longitude}`;
            if (!groups[key]) groups[key] = [];
            groups[key].push(index);
        });

        // Spread markers in a circle for groups with 2+ days
        Object.values(groups).forEach(indices => {
            if (indices.length < 2) return;

            const angleStep = (2 * Math.PI) / indices.length;
            indices.forEach((idx, i) => {
                const angle = angleStep * i - Math.PI / 2;
                offsets[idx] = {
                    lat: radius * Math.sin(angle),
                    lng: radius * Math.cos(angle),
                };
            });
        });

        return offsets;
    }
}

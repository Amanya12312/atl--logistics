@props(['order'])

@php
    $delivery = $order->delivery;
    $warehouse = $delivery?->warehouse;
    $address = $order->address;
    
    // Используем Бишкек как дефолт координаты (42.8746° N, 74.5698° E)
    $warehouseLat = $warehouse?->latitude ?? 42.8746;
    $warehouseLng = $warehouse?->longitude ?? 74.5698;
    $addressLat = $address?->latitude ?? 42.8746;
    $addressLng = $address?->longitude ?? 74.5698;
@endphp

<style>
    #delivery-map {
        border: 0 !important;
        border-radius: 12px !important;
        background-color: var(--bs-body-bg);
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .warehouse-marker {
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }

    /* Тёмная тема для карты */
    [data-theme="dark"] #delivery-map,
    .dark-theme #delivery-map {
        background-color: #181c27;
    }

    [data-theme="dark"] .delivery-map-content,
    .dark-theme .delivery-map-content {
        color: #e8eaf0;
    }

    [data-theme="dark"] .delivery-map-content strong,
    .dark-theme .delivery-map-content strong {
        color: #e8eaf0;
    }
</style>

<div class="card order-card mb-3">
    <h6 class="fw-bold mb-3">
        <i class="bi bi-geo-alt me-2 text-primary"></i>Маршрут доставки
    </h6>

    @if($delivery && $address)
        <div id="delivery-map" style="height: 300px; border-radius: 12px; margin-bottom: 1rem;"></div>
        
        <div class="small delivery-map-content">
            <div class="d-flex align-items-start gap-2 mb-2">
                <i class="bi bi-box-seam text-info mt-1" style="font-size: 1.1rem;"></i>
                <div>
                    <strong>Склад:</strong><br>
                    <span class="text-muted">
                        {{ $warehouse?->name ?? 'Склад' }}<br>
                        <small>{{ $warehouse?->address ?? 'Адрес не указан' }}</small>
                    </span>
                </div>
            </div>
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-geo-alt text-danger mt-1" style="font-size: 1.1rem;"></i>
                <div>
                    <strong>Доставка:</strong><br>
                    <span class="text-muted">
                        {{ $address->full_address ?? $address->address }}
                    </span>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info mb-0" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            <small>Карта будет доступна после подтверждения доставки</small>
        </div>
    @endif
</div>

@if($delivery && $address)
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация карты
    const map = L.map('delivery-map').setView(
        [{{ $warehouseLat }}, {{ $warehouseLng }}],
        12
    );

    // Добавление слоя карты OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Маркер склада
    const warehouseMarker = L.marker(
        [{{ $warehouseLat }}, {{ $warehouseLng }}],
        {
            icon: L.icon({
                iconUrl: 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 2L2 7V12H3V20H21V12H22V7L12 2Z"/></svg>',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32],
                className: 'warehouse-marker'
            })
        }
    ).addTo(map);
    warehouseMarker.bindPopup(
        '<div class="text-center">' +
        '<strong>{{ $warehouse?->name ?? 'Склад' }}</strong><br>' +
        '<small>{{ $warehouse?->address ?? 'Адрес не указан' }}</small>' +
        '</div>'
    );

    // Маркер адреса доставки
    const addressMarker = L.marker(
        [{{ $addressLat }}, {{ $addressLng }}],
        {
            icon: L.icon({
                iconUrl: 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgb(220,53,69)"><path d="M12 2C6.48 2 2 6.48 2 12c0 8 10 19 10 19s10-11 10-19c0-5.52-4.48-10-10-10zm0 15c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            })
        }
    ).addTo(map);
    addressMarker.bindPopup(
        '<div class="text-center">' +
        '<strong>Адрес доставки</strong><br>' +
        '<small>{{ $address->full_address ?? $address->address }}</small>' +
        '</div>'
    );

    // Линия между точками
    const line = L.polyline(
        [
            [{{ $warehouseLat }}, {{ $warehouseLng }}],
            [{{ $addressLat }}, {{ $addressLng }}]
        ],
        {
            color: '#0d6efd',
            weight: 3,
            opacity: 0.7,
            dashArray: '5, 10'
        }
    ).addTo(map);

    // Подогнать зум под оба маркера
    const group = new L.featureGroup([warehouseMarker, addressMarker]);
    map.fitBounds(group.getBounds().pad(0.1));
});
</script>

<style>
#delivery-map {
    border: 1px solid var(--bs-border-color);
    background-color: var(--bs-body-bg);
}

.warehouse-marker {
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}
</style>
@endif

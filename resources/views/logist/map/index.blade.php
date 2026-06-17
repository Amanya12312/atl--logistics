@extends('layouts.app')

@section('title', 'Карта доставок')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold">
                <i class="bi bi-map me-2 text-primary"></i>
                Карта активных доставок
            </h2>
            <small class="text-muted">Все активные доставки по зонам</small>
        </div>
    </div>

    <div class="row g-3">
        <!-- Map -->
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div id="logist-map" style="height: 600px; border-radius: 8px;"></div>
                </div>
            </div>
        </div>

        <!-- Sidebar with Legend and Stats -->
        <div class="col-lg-3">
            <!-- Legend -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Легенда
                    </h6>
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-secondary" style="width: 20px; height: 20px; padding: 0;"></span>
                            <span>Ожидание</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-info" style="width: 20px; height: 20px; padding: 0;"></span>
                            <span>Назначен</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-warning text-dark" style="width: 20px; height: 20px; padding: 0;"></span>
                            <span>На сборке</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary" style="width: 20px; height: 20px; padding: 0;"></span>
                            <span>В пути</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success" style="width: 20px; height: 20px; padding: 0;"></span>
                            <span>Доставлено</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Deliveries List -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-list me-2 text-primary"></i>
                        Доставки
                    </h6>
                    <div id="deliveries-list" class="d-flex flex-column gap-2" style="max-height: 450px; overflow-y: auto;">
                        <div class="text-center text-muted py-4">
                            <small>Загрузка...</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация карты
    const map = L.map('logist-map').setView([42.8746, 74.5698], 11);

    // Добавление слоя карты OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Маркер группы
    const markerGroup = L.featureGroup().addTo(map);
    
    // Функция для получения иконки по статусу
    function getMarkerIcon(status) {
        const iconMap = {
            'pending': 'rgb(108, 117, 125)',      // secondary (gray)
            'assigned': 'rgb(13, 202, 240)',      // info (cyan)
            'picked_up': 'rgb(255, 193, 7)',     // warning (yellow)
            'in_transit': 'rgb(13, 110, 253)',   // primary (blue)
            'delivered': 'rgb(25, 135, 84)',     // success (green)
            'failed': 'rgb(220, 53, 69)',        // danger (red)
        };

        const color = iconMap[status] || 'rgb(108, 117, 125)';

        return L.icon({
            iconUrl: `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="${encodeURIComponent(color)}"><path d="M12 2C6.48 2 2 6.48 2 12c0 8 10 19 10 19s10-11 10-19c0-5.52-4.48-10-10-10zm0 15c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>`,
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });
    }

    // Загрузка доставок с сервера
    fetch('{{ route("logist.map.data") }}')
        .then(response => response.json())
        .then(data => {
            const deliveriesList = document.getElementById('deliveries-list');
            deliveriesList.innerHTML = '';

            data.features.forEach(feature => {
                const props = feature.properties;
                const coords = feature.geometry.coordinates;

                // Добавление маркера на карту
                const marker = L.marker([coords[1], coords[0]], {
                    icon: getMarkerIcon(props.status)
                })
                    .bindPopup(`
                        <div class="small">
                            <strong>Заказ #${props.orderId}</strong><br>
                            <span class="badge bg-${props.statusColor}">${props.statusLabel}</span><br>
                            <small class="text-muted">
                                <i class="bi bi-geo-alt"></i> ${props.address}<br>
                                <i class="bi bi-map"></i> ${props.zone}<br>
                                <i class="bi bi-person"></i> ${props.courier}<br>
                                <i class="bi bi-telephone"></i> ${props.phone}
                            </small>
                        </div>
                    `)
                    .addTo(markerGroup);

                // Добавление в список
                const item = document.createElement('div');
                item.className = 'p-2 border rounded cursor-pointer';
                item.style.cursor = 'pointer';
                item.innerHTML = `
                    <div class="d-flex align-items-start gap-2">
                        <span class="badge bg-${props.statusColor}" style="margin-top: 2px;"></span>
                        <div class="flex-grow-1 min-width-0">
                            <div class="fw-semibold small">#${props.orderId}</div>
                            <div class="text-muted small text-truncate">${props.zone}</div>
                            <div class="text-muted small text-truncate">${props.address}</div>
                        </div>
                    </div>
                `;
                item.addEventListener('click', function() {
                    map.setView([coords[1], coords[0]], 14);
                    marker.openPopup();
                });
                deliveriesList.appendChild(item);
            });

            // Подогнать зум под все маркеры
            if (markerGroup.getLayers().length > 0) {
                map.fitBounds(markerGroup.getBounds().pad(0.1));
            }
        })
        .catch(error => {
            console.error('Error loading deliveries:', error);
            document.getElementById('deliveries-list').innerHTML = 
                '<div class="alert alert-danger mb-0"><small>Ошибка загрузки доставок</small></div>';
        });
});
</script>
@endsection

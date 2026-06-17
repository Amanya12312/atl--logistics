@props(['delivery'])

<style>
.timeline {
    position: relative;
    padding: 0;
}

.timeline-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    position: relative;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

/* Timeline line connecting dots */
.timeline::before {
    content: '';
    position: absolute;
    left: calc(0.75rem - 1px);
    top: 2rem;
    bottom: -0.75rem;
    width: 2px;
    background: linear-gradient(to bottom, var(--bs-secondary), var(--bs-secondary-bg));
}

.timeline-item:last-child::after {
    content: '';
    position: absolute;
    left: calc(0.75rem - 1px);
    top: 2rem;
    width: 2px;
    height: calc(100% - 2rem + 0.75rem);
    background: transparent;
}

/* Marker (dot) */
.timeline-marker {
    width: 1.5rem;
    height: 1.5rem;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 0.25rem;
    border: 3px solid var(--bs-body-bg);
    box-shadow: 0 0 0 2px var(--bs-body-bg);
}

.timeline-marker.bg-success {
    background-color: var(--bs-success) !important;
}

.timeline-marker.bg-warning {
    background-color: var(--bs-warning) !important;
}

.timeline-marker.bg-primary {
    background-color: var(--bs-primary) !important;
}

.timeline-marker.bg-danger {
    background-color: var(--bs-danger) !important;
}

.timeline-marker.bg-info {
    background-color: var(--bs-info) !important;
}

.timeline-marker.bg-secondary {
    background-color: var(--bs-secondary) !important;
}

/* Active marker - slightly larger with shadow */
.timeline-item--active .timeline-marker {
    width: 1.75rem;
    height: 1.75rem;
    margin-top: 0.125rem;
    box-shadow: 0 0 0 3px var(--bs-body-bg), 0 0 8px rgba(0, 0, 0, 0.15);
}

/* Content */
.timeline-content {
    flex: 1;
    padding-top: 0.25rem;
}

/* Тёмная тема */
[data-theme="dark"] .timeline-marker,
.dark-theme .timeline-marker {
    border-color: #181c27;
    box-shadow: 0 0 0 2px #181c27;
}

[data-theme="dark"] .timeline-item--active .timeline-marker,
.dark-theme .timeline-item--active .timeline-marker {
    box-shadow: 0 0 0 3px #181c27, 0 0 8px rgba(0, 0, 0, 0.15);
}

[data-theme="dark"] .timeline::before,
.dark-theme .timeline::before {
    background: linear-gradient(to bottom, rgba(108, 117, 125, 0.5), rgba(108, 117, 125, 0.3));
}
</style>

<div class="card order-card mb-3">
    <h6 class="fw-bold mb-4">
        <i class="bi bi-geo-alt me-2 text-primary"></i>История доставки
    </h6>

    @if($delivery->tracking->isNotEmpty())
        <div class="timeline">
            @foreach($delivery->tracking->sortByDesc('created_at') as $index => $event)
                <div class="timeline-item {{ $index === 0 ? 'timeline-item--active' : '' }}">
                    <!-- Timeline dot -->
                    <div class="timeline-marker bg-{{ $event->status_color }} 
                        @if($index === 0) 
                            shadow
                        @endif
                    "></div>

                    <!-- Timeline content -->
                    <div class="timeline-content">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <div>
                                <span class="badge bg-{{ $event->status_color }} bg-opacity-10 text-{{ $event->status_color }} border border-{{ $event->status_color }} border-opacity-25">
                                    {{ $event->status_label }}
                                </span>
                            </div>
                            <small class="text-muted">
                                {{ $event->created_at->locale('ru')->isoFormat('D MMM HH:mm') }}
                            </small>
                        </div>

                        @if($event->location)
                            <div class="text-muted small mb-2">
                                <i class="bi bi-geo-alt-fill text-{{ $event->status_color }}"></i>
                                {{ $event->location }}
                            </div>
                        @endif

                        @if($event->note)
                            <div class="bg-light p-2 rounded small">
                                {{ $event->note }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info mb-0" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            <small>Событий трекинга пока нет</small>
        </div>
    @endif
</div>

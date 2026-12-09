@php
    $icons = [
        'danger'  => 'bi-exclamation-circle-fill',
        'success' => 'bi-check-circle-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        'info'    => 'bi-info-circle-fill',
    ];
    $icon = $icons[$type] ?? 'bi-info-circle-fill';
@endphp

<div class="alert custom-alert custom-alert-{{ $type }} alert-dismissible fade show" role="alert">
    <div class="custom-alert-content">
        <i class="bi {{ $icon }} custom-alert-icon"></i>
        <span>{{ $message }}</span>
    </div>
    <button type="button" class="custom-alert-close" data-bs-dismiss="alert" aria-label="Close">
        <i class="bi bi-x-lg"></i>
    </button>
</div>
@props([
    'id' => 'modalDefault',
    'titulo' => 'Título del modal',
    'icono' => null,        {{-- bi-info-circle, bi-check-circle, etc --}}
    'color' => 'primary',   {{-- primary, secondary, success, warning, danger --}}
    'size' => 'md'          {{-- sm | md | lg | xl --}}
])

@php
    $sizes = [
        'sm' => 'modal-sm',
        'md' => '',
        'lg' => 'modal-lg',
        'xl' => 'modal-xl',
    ];

    $colorClasses = [
        'primary' => 'text-primary',
        'secondary' => 'text-secondary',
        'success' => 'text-success',
        'warning' => 'text-warning',
        'danger' => 'text-danger',
    ];
@endphp

<div class="modal fade" id="{{ $id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered {{ $sizes[$size] ?? '' }}">
        <div class="modal-content">

            {{-- HEADER --}}
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-3">
                    @if($icono)
                        <i class="bi {{ $icono }} {{ $colorClasses[$color] ?? '' }} fs-4 d-flex align-items-center"></i>
                    @endif
                    {{ $titulo }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body">
                <div class="py-4">
                    {{ $slot }}
                </div>
            </div>

            {{-- FOOTER OPCIONAL --}}
            @if (isset($footer))
                <div class="modal-footer">
                    {{ $footer }}
                </div>
            @endif

        </div>
    </div>
</div>

@props([
    'id' => 'modal-default',
    'title' => 'Título del modal',
    'size' => '',        {{-- sm | lg | xl --}}
    'closeLabel' => 'Cerrar',
])

<div 
    x-data="{ open: false }"
    x-on:open-modal-{{ $id }}.window="open = true"
    x-on:close-modal-{{ $id }}.window="open = false"
>
    {{-- Overlay --}}
    <div 
        class="modal fade"
        tabindex="-1"
        x-bind:class="open ? 'show d-block' : ''"
        x-on:click.self="open = false"
        style="background: rgba(0,0,0,0.55); backdrop-filter: blur(0px);"
    >
        <div class="modal-dialog {{ $size }} modal-dialog modal-dialog-scrollable">
            <div class="modal-content shadow-lg border rounded-3">

                {{-- Header --}}
                <div class="modal-header border rounded-top-3 p-3 mb-3">
                    <h5 class="modal-title fw-semibold">
                        {{ $title }}
                    </h5>
                    <button type="button" class="btn-close" x-on:click="open = false"></button>
                </div>

                {{-- Body --}}
                <div class="modal-body pt-3">
                    {{ $slot }}
                </div>

                {{-- Footer --}}
                {{-- <div class="modal-footer border-0">
                    @if (isset($footer))
                        {{ $footer }}
                    @else
                        <button type="button" class="btn btn-light border" x-on:click="open = false">
                            {{ $closeLabel }}
                        </button>
                    @endif
                </div> --}}

            </div>
        </div>
    </div>
</div>

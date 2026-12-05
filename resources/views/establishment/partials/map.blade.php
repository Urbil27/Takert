<div class="{{ $class ?? '' }} establishment-map"
     data-map
     data-latitude="{{ $establishment->latitude }}"
     data-longitude="{{ $establishment->longitude }}"
     data-zoom="17"
     role="img"
     aria-label="{{ __('Location') }}: {{ $establishment->name }}"></div>

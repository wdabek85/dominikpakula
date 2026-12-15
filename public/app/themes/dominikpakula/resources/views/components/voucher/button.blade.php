{{-- Przycisk otwierający okno zamówienia vouchera (voucher.js). service = ID usługi wybranej z góry --}}
@props([
  'label' => 'Kup voucher na prezent',
  'service' => null,
  'arrow' => true,
  'size' => 'sm',
])

@php
  $iconSvg = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 my-0.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7" /></svg>';
@endphp

<x-button
  :label="$label"
  :size="$size"
  :icon="$arrow ? 'right' : 'none'"
  :iconSvg="$iconSvg"
  :data-voucher-service="$service"
  aria-haspopup="dialog"
  {{ $attributes->merge(['class' => 'voucher-trigger cursor-pointer']) }}
/>

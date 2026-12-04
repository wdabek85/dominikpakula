{{--
  Nadtytuł wstawki sprzedażowej: wersaliki Poppins + kreska 48 px PO tekście.
  (Inny niż x-eyebrow sekcji — tamten to Metrophobic z kreską przed tekstem.)
--}}
@props(['label' => ''])

@if ($label)
  <p {{ $attributes->merge(['class' => 'flex items-center gap-4 font-poppins text-[13px] leading-none uppercase tracking-[0.12em] text-[#19121e]']) }}>
    <span>{{ $label }}</span>
    <span class="block h-px w-12 shrink-0 bg-[#19121e]" aria-hidden="true"></span>
  </p>
@endif

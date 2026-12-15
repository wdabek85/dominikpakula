{{-- Śnieżynki w tle hero (tryb świąteczny) — czysto dekoracyjne, pozycje z Figmy --}}
@php
  $desktop = [
    'left-[7.6%] top-[90px] size-[34px] opacity-30',
    'left-[14.9%] top-[300px] size-5 opacity-25',
    'left-[4.9%] top-[420px] size-6 opacity-25',
    'left-[22.9%] top-[44px] size-4 opacity-25',
    'left-[89.6%] top-[120px] size-[30px] opacity-30',
    'left-[82.6%] top-[330px] size-5 opacity-25',
    'left-[93%] top-[400px] size-[26px] opacity-25',
    'left-[76.4%] top-[52px] size-[18px] opacity-25',
  ];
  $mobile = [
    'left-3.5 top-[18px] size-[18px] opacity-30',
    'right-3.5 top-[84px] size-5 opacity-30',
    'left-2.5 top-[204px] size-4 opacity-25',
    'right-[13px] top-[372px] size-4 opacity-25',
  ];
@endphp

<div class="absolute inset-x-0 bottom-0 top-14 lg:top-[68px] pointer-events-none text-[#19121e]" aria-hidden="true">
  @foreach ($desktop as $position)
    <x-icons.snowflake class="absolute hidden lg:block {{ $position }}" />
  @endforeach

  @foreach ($mobile as $position)
    <x-icons.snowflake class="absolute lg:hidden {{ $position }}" />
  @endforeach
</div>

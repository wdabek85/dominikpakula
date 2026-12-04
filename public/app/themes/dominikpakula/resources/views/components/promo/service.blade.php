{{--
  Wstawka: Usługa (Figma „Wstawka sprzedażowa / Usługa”).
  Układ zależy od szerokości karty (container queries): wąsko zdjęcie 260 px nad tekstem,
  karta ≥ 672 px — zdjęcie jako pionowy pas 270 px po lewej.
  Lista usług z CPT service (nazwa, cena, link). Przycisk otwiera modal rezerwacji (.booking-trigger).
--}}
@props(['promo'])

<aside class="not-prose @container my-10 lg:my-14" aria-labelledby="{{ $promo['uid'] }}-title">
<div class="flex flex-col overflow-hidden rounded-[5px] bg-[#f9f9f9] @2xl:flex-row">
  @if ($promo['image'])
    <div class="relative h-[260px] shrink-0 @2xl:h-auto @2xl:w-[270px]">
      {!! $promo['image'] !!}
    </div>
  @endif

  <div class="flex min-w-0 flex-1 flex-col gap-3 px-5 py-7 @2xl:p-10">
    <x-promo.eyebrow :label="$promo['eyebrow']" />

    <p
      id="{{ $promo['uid'] }}-title"
      class="font-poppins font-medium text-[22px] leading-[30px] text-[#19121e] @2xl:text-[28px] @2xl:leading-9"
    >
      {{ $promo['title'] }}
    </p>

    @if ($promo['text'])
      <p class="font-poppins text-sm leading-[22px] text-[#6b6973] @2xl:text-[15px] @2xl:leading-6">
        {{ $promo['text'] }}
      </p>
    @endif

    @if ($promo['services'])
      <ul class="flex flex-col gap-2 pt-1.5" role="list">
        @foreach ($promo['services'] as $service)
          <li>
            <a
              href="{{ $service['url'] }}"
              class="group flex items-center gap-3 rounded-[5px] bg-white px-4 py-3 text-[#19121e] transition-shadow hover:shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
              <span class="min-w-0 flex-1 font-metro text-[15px] leading-5">{{ $service['title'] }}</span>
              @if ($service['price'])
                <span class="shrink-0 whitespace-nowrap font-poppins text-base">{{ $service['price'] }}</span>
              @endif
              <span class="shrink-0 font-poppins text-base text-[#1c398e] transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
            </a>
          </li>
        @endforeach
      </ul>
    @endif

    <div class="flex flex-col items-start gap-2 pt-2 @2xl:flex-row @2xl:items-center @2xl:gap-4">
      <x-button
        variant="primary"
        :label="$promo['buttonLabel']"
        class="booking-trigger shrink-0 cursor-pointer"
        aria-haspopup="dialog"
      />

      <x-promo.note :lines="$promo['noteLines']" class="text-[#6b6973]" />
    </div>
  </div>
</div>
</aside>

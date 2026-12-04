{{--
  Wstawka: Voucher (Figma „Wstawka sprzedażowa / Voucher z ręką”).
  Układ zależy od szerokości KARTY (container queries), nie ekranu — kolumna wpisu
  obok sidebara na lg ma tylko ~550–750 px. Wąsko: tekst, pod nim ręka na środku.
  Karta ≥ 768 px: tekst po lewej, ręka przy prawej krawędzi.
  Przycisk otwiera globalny modal zamówienia vouchera (.voucher-trigger).
--}}
@props(['promo'])

<aside class="not-prose @container my-10 lg:my-14" aria-labelledby="{{ $promo['uid'] }}-title">
<div class="flex flex-col overflow-hidden rounded-xl bg-[#eff2f7] @3xl:flex-row @3xl:items-end @3xl:justify-between">
  <div class="flex flex-col gap-3 px-5 pt-7 @3xl:max-w-[512px] @3xl:py-7 @3xl:pl-[52px] @3xl:pr-0">
    @if ($promo['eyebrow'])
      <p class="font-poppins font-medium text-xs uppercase tracking-[0.14em] text-[#1c398e]">
        {{ $promo['eyebrow'] }}
      </p>
    @endif

    <p
      id="{{ $promo['uid'] }}-title"
      class="font-poppins font-semibold text-[26px] leading-8 tracking-[-0.015em] text-[#19121e] @3xl:text-[28px] @3xl:leading-[34px]"
    >
      {{ $promo['title'] }}
    </p>

    @if ($promo['text'])
      <p class="font-poppins text-[15px] leading-[22px] text-[#5c5e6e]">
        {{ $promo['text'] }}
      </p>
    @endif

    <div class="flex flex-col items-start gap-2.5 pt-1.5 @3xl:flex-row @3xl:items-center @3xl:gap-4 @3xl:pt-2.5">
      <x-button
        variant="primary"
        size="sm"
        shape="rounded"
        :label="$promo['buttonLabel']"
        class="voucher-trigger shrink-0 cursor-pointer"
        aria-haspopup="dialog"
        aria-controls="voucher-modal"
      />

      <x-promo.note :lines="$promo['noteLines']" class="text-[#5c5e6e] @3xl:whitespace-nowrap" />
    </div>
  </div>

  @if ($promo['image'])
    <div class="mt-2 self-center shrink-0 @3xl:mt-0 @3xl:mr-1 @3xl:self-end">
      {!! $promo['image'] !!}
    </div>
  @endif
</div>
</aside>

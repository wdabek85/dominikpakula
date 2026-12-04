{{--
  Wstawka: Voucher (Figma „Wstawka sprzedażowa / Voucher z ręką”).
  Mobile: tekst, pod nim ręka z voucherem na środku. md+: tekst po lewej, ręka przy prawej krawędzi.
  Przycisk otwiera globalny modal zamówienia vouchera (.voucher-trigger).
--}}
@props(['promo'])

<aside
  class="not-prose my-10 lg:my-14 flex flex-col overflow-hidden rounded-xl bg-[#eff2f7] md:flex-row md:items-end md:justify-between"
  aria-labelledby="{{ $promo['uid'] }}-title"
>
  <div class="flex flex-col gap-3 px-5 pt-7 md:max-w-[512px] md:py-7 md:pl-[52px] md:pr-0">
    @if ($promo['eyebrow'])
      <p class="font-poppins font-medium text-xs uppercase tracking-[0.14em] text-[#1c398e]">
        {{ $promo['eyebrow'] }}
      </p>
    @endif

    <p
      id="{{ $promo['uid'] }}-title"
      class="font-poppins font-semibold text-[26px] leading-8 tracking-[-0.015em] text-[#19121e] md:text-[28px] md:leading-[34px]"
    >
      {{ $promo['title'] }}
    </p>

    @if ($promo['text'])
      <p class="font-poppins text-[15px] leading-[22px] text-[#5c5e6e]">
        {{ $promo['text'] }}
      </p>
    @endif

    <div class="flex flex-col items-start gap-2.5 pt-1.5 md:flex-row md:items-center md:gap-4 md:pt-2.5">
      <x-button
        variant="primary"
        size="sm"
        shape="rounded"
        :label="$promo['buttonLabel']"
        class="voucher-trigger shrink-0 cursor-pointer"
        aria-haspopup="dialog"
        aria-controls="voucher-modal"
      />

      <x-promo.note :lines="$promo['noteLines']" class="text-[#5c5e6e] md:whitespace-nowrap" />
    </div>
  </div>

  @if ($promo['image'])
    <div class="mt-2 self-center shrink-0 md:mt-0 md:mr-1 md:self-end">
      {!! $promo['image'] !!}
    </div>
  @endif
</aside>

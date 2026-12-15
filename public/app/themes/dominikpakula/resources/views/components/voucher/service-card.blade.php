{{--
  Karta usługi na stronie Voucher.
  Mobile: ikona obok nazwy i ceny. Od md: kolumna nazwa → ikona → opis → cena → przycisk.
--}}
@props(['card'])

<article class="h-full bg-[#f1f1f1] rounded p-5 md:pt-6 grid grid-cols-[64px_1fr] content-start gap-x-4 md:flex md:flex-col text-[#19121e]">
  <h3 class="col-start-2 row-start-1 self-end font-poppins font-medium text-[19px] leading-[26px] md:self-auto md:min-h-[52px]">
    {{ $card['title'] }}
  </h3>

  @if ($card['icon'])
    <img
      src="{{ $card['icon']['url'] }}"
      alt=""
      aria-hidden="true"
      width="72"
      height="72"
      loading="lazy"
      class="col-start-1 row-start-1 row-span-2 self-center size-16 md:self-start md:size-[72px] md:mt-4 md:mb-5 object-contain"
    >
  @endif

  @if ($card['description'])
    <p class="col-span-2 row-start-3 mt-3.5 md:mt-0 font-poppins text-[15px] leading-[23px] md:text-sm md:leading-[21px] text-[#19121e]/80">
      {{ $card['description'] }}
    </p>
  @endif

  @if ($card['price'])
    <p class="col-start-2 row-start-2 self-start mt-0.5 font-poppins font-medium text-lg leading-6 md:self-auto md:mt-auto md:pt-5 md:text-[26px] md:leading-[34px]">
      {{ $card['price'] }}
    </p>
  @endif

  <div class="col-span-2 row-start-4 mt-3.5 md:mt-3 flex items-center gap-4 md:flex-col md:items-start md:gap-3">
    <x-voucher.button
      label="Kup voucher"
      :service="$card['id']"
      :arrow="false"
      :aria-label="'Kup voucher: ' . $card['title']"
      class="flex-1 md:flex-none md:w-full !px-3 !py-2 !text-sm"
    />

    <a
      href="{{ $card['linkUrl'] }}"
      aria-label="Dowiedz się więcej: {{ $card['title'] }}"
      class="py-1 font-poppins text-sm leading-5 !underline underline-offset-2 whitespace-nowrap hover:opacity-70 transition-opacity focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
    >
      Dowiedz się więcej
    </a>
  </div>
</article>

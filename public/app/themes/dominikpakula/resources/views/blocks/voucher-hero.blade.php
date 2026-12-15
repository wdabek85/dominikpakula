{{-- Górny padding = wysokość przezroczystego nagłówka, który leży na tle hero --}}
<section class="relative pt-14 lg:pt-[68px] bg-linear-to-b from-[#f1f1f1] via-[#f1f1f1] via-[45%] to-white overflow-hidden">
  @if ($festive)
    <x-voucher.snow />
  @endif

  <div class="relative mx-auto max-w-[1440px] px-4 lg:px-20 py-10 lg:pt-[72px] lg:pb-16 flex flex-col items-center gap-6 lg:gap-8 text-center">
    @if ($badges)
      <ul class="flex flex-wrap justify-center gap-2 lg:gap-3">
        @foreach ($badges as $badge)
          <li class="flex items-center gap-1.5 rounded-full bg-white/85 py-1.5 pl-2.5 pr-3 lg:py-2 lg:pl-3 lg:pr-4 font-poppins text-xs leading-5 lg:text-sm lg:leading-5 text-[#19121e]">
            <x-icons.check-circle class="size-4 lg:size-[18px] shrink-0 text-accent" />
            <span class="lg:hidden">{{ $badge['short'] }}</span>
            <span class="hidden lg:inline">{{ $badge['text'] }}</span>
          </li>
        @endforeach
      </ul>
    @endif

    <div class="flex flex-col items-center gap-4 lg:gap-5">
      <h1 class="max-w-[300px] sm:max-w-[640px] lg:max-w-[1080px] font-poppins font-medium text-[32px] leading-10 lg:text-[56px] lg:leading-[66px] text-balance text-[#19121e]">
        {{ $title }}
      </h1>

      @if ($text)
        <p class="max-w-[920px] font-poppins text-base leading-[26px] lg:text-xl lg:leading-8 text-[#19121e]/75">
          {!! $text !!}
        </p>
      @endif
    </div>

    <div class="w-full lg:w-auto flex flex-col items-center gap-3.5">
      <div class="relative w-full lg:w-auto">
        <x-voucher.button :label="$buttonText" class="w-full lg:w-auto lg:!px-9 lg:!py-[15px] lg:!text-lg" />

        @if ($festive)
          <x-icons.santa-hat class="absolute w-[54px] -left-[11px] -top-[22px] lg:w-[67px] lg:-left-6 lg:-top-[27px] -rotate-12 -scale-x-100 pointer-events-none" />
        @endif
      </div>

      @if ($note)
        <p class="font-poppins text-[13px] leading-[22px] lg:text-[15px] text-[#19121e]/75">{{ $note }}</p>
      @endif
    </div>
  </div>

  @if ($socialTitle || $socialQuote)
    <div class="relative border-t border-[#19121e]/10">
      <div class="mx-auto max-w-[1440px] px-4 lg:px-20 py-6 flex flex-col lg:flex-row items-center justify-center gap-2 lg:gap-6 text-center font-poppins">
        @if ($socialTitle)
          <p class="font-semibold text-[15px] leading-6 lg:text-lg lg:leading-7 text-[#19121e]">{{ $socialTitle }}</p>
        @endif

        @if ($socialTitle && $socialQuote)
          <span class="hidden lg:block w-px h-7 bg-[#19121e]/20" aria-hidden="true"></span>
        @endif

        @if ($socialQuote)
          <p class="text-[13px] leading-5 lg:text-[15px] lg:leading-6 text-[#19121e]/75">{{ $socialQuote }}</p>
        @endif
      </div>
    </div>
  @endif
</section>

{{--
  Wstawka: Newsletter (Figma „Wstawka sprzedażowa / Newsletter”).
  Formularz obsługuje resources/js/components/newsletter-form.js (wrapper [data-newsletter]),
  zapis do Brevo. Wartość data-newsletter = źródło zapisu w analityce („reklama-<slug>”).
  Checkbox zgody zostaje (RODO — zgoda na marketing musi być aktywna), mimo że w Figmie jest sam tekst.
--}}
@props(['promo'])

<aside
  class="not-prose @container my-10 lg:my-14"
  aria-labelledby="{{ $promo['uid'] }}-title"
  data-newsletter="{{ $promo['source'] }}"
>
<div class="flex flex-col gap-6 border-y border-[#19121e] py-9 @2xl:flex-row @2xl:items-center @2xl:gap-12">
  <div class="flex min-w-0 flex-1 flex-col gap-2.5">
    <x-promo.eyebrow :label="$promo['eyebrow']" class="mb-0.5" />

    <p id="{{ $promo['uid'] }}-title" class="font-poppins font-medium text-[22px] leading-[30px] text-[#19121e]">
      {{ $promo['title'] }}
    </p>

    @if ($promo['text'])
      <p class="font-poppins text-sm leading-[22px] text-[#6b6973]">
        {{ $promo['text'] }}
      </p>
    @endif
  </div>

  <div class="flex w-full flex-col gap-2.5 @2xl:w-[360px] @2xl:shrink-0">
    <form class="flex flex-col gap-2.5" novalidate>

      {{-- Honeypot --}}
      <div class="absolute -left-[9999px] -top-[9999px]" aria-hidden="true">
        <label for="{{ $promo['uid'] }}-website">Nie wypełniaj tego pola</label>
        <input type="text" id="{{ $promo['uid'] }}-website" name="website" autocomplete="off" tabindex="-1">
      </div>

      <div class="flex gap-2">
        <label for="{{ $promo['uid'] }}-email" class="sr-only">Twój adres e-mail</label>
        <input
          type="email"
          id="{{ $promo['uid'] }}-email"
          name="email"
          placeholder="Twój e-mail"
          required
          autocomplete="email"
          class="min-w-0 flex-1 rounded-[5px] border border-[#d4d4db] bg-white px-3.5 font-poppins text-sm text-[#19121e] placeholder:text-[#6b6973] outline-none transition-colors focus:border-primary focus-visible:ring-2 focus-visible:ring-primary"
        >
        <x-button
          type="submit"
          variant="primary"
          :label="$promo['buttonLabel']"
          class="shrink-0 cursor-pointer disabled:cursor-not-allowed disabled:opacity-60"
        />
      </div>

      <label class="flex cursor-pointer items-start gap-2 font-poppins text-[11px] leading-4 text-[#6b6973]">
        <input
          type="checkbox"
          name="gdpr"
          required
          class="mt-px size-3.5 shrink-0 accent-primary focus-visible:ring-2 focus-visible:ring-primary"
        >
        <span>Zapisując się, akceptujesz <a href="{{ home_url('/polityka-prywatnosci/') }}" class="underline transition-colors hover:text-primary">politykę prywatności</a> i zgadzasz się na newsletter. Wypisujesz się jednym kliknięciem.</span>
      </label>
    </form>

    <p data-newsletter-error class="hidden font-poppins text-sm leading-relaxed text-red-700" role="alert"></p>
    <p data-newsletter-success class="hidden font-poppins text-sm leading-relaxed text-green-700" role="status"></p>
  </div>
</div>
</aside>

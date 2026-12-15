{{-- Baner voucherowy (teksty: Ustawienia strony → „Teksty na stronach usług”) --}}
@props(['href' => '', 'serviceName' => null])

<x-cta-banner
  :href="$href ?: home_url('/voucher/')"
  :title="$serviceTexts['gift_title']"
  :text="$serviceTexts['gift_text']"
  aria-label="Kup voucher na prezent"
  {{ $attributes }}
>
  <span class="underline">Jest osobna strona do zakupu vouchera na {{ $serviceName ?: (get_the_title() ?: 'tę usługę') }}</span>.
</x-cta-banner>

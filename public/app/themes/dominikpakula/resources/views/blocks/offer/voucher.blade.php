{{-- Oferta na stronie Voucher: 5 kart w rzędzie, „Kup voucher” otwiera okno z wybraną usługą --}}
<x-section>
  <div class="flex flex-col gap-3 max-w-[860px] mb-6 lg:mb-9">
    @if ($label)
      <x-eyebrow :label="$label" variant="large" :line="false" compact />
    @endif

    @if ($title)
      <x-heading>{!! $title !!}</x-heading>
    @endif
  </div>

  @if ($cards)
    <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3 md:gap-4">
      @foreach ($cards as $card)
        <li><x-voucher.service-card :card="$card" /></li>
      @endforeach
    </ul>
  @endif
</x-section>

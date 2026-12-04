{{--
  Blok „Reklama” — wstawka sprzedażowa wybrana z biblioteki (CPT promo).
  Wariant (voucher / newsletter / service) to osobny komponent w components/promo/.

  Klasy i atrybuty celowo bez słów „ad”/„reklama” — blokery reklam je ukrywają.
--}}
@if ($promo)

  @switch($promo['type'])
    @case('voucher')
      <x-promo.voucher :promo="$promo" />
      @break
    @case('newsletter')
      <x-promo.newsletter :promo="$promo" />
      @break
    @case('service')
      <x-promo.service :promo="$promo" />
      @break
  @endswitch

@elseif ($isPreview)

  <x-block-placeholder
    title="Reklama"
    :hint="$hasSelection
      ? 'Wybrana reklama nie ma tytułu albo typu — uzupełnij ją w menu Reklamy.'
      : 'Wybierz reklamę z biblioteki w panelu po prawej. Nowe reklamy dodajesz w menu Reklamy.'"
  />

@endif

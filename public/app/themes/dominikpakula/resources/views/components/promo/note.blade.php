{{--
  Dopisek przy przycisku wstawki. Linijki: na telefonie w jednym ciągu
  rozdzielone „·”; gdy karta ma ≥ 768 px (@3xl, układ poziomy) — każda w osobnej linii.
  Wymaga przodka z klasą @container.
--}}
@props(['lines' => []])

@if ($lines)
  <p {{ $attributes->merge(['class' => 'font-poppins text-xs leading-[17px]']) }}>
    @foreach ($lines as $line)
      @if (! $loop->first)
        <span class="@3xl:hidden" aria-hidden="true"> · </span>
      @endif
      <span class="@3xl:block">{{ $line }}</span>
    @endforeach
  </p>
@endif

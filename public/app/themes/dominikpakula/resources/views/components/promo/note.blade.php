{{--
  Dopisek przy przycisku wstawki. Linijki: na telefonie w jednym ciągu
  rozdzielone „·”, od md każda w osobnej linii.
--}}
@props(['lines' => []])

@if ($lines)
  <p {{ $attributes->merge(['class' => 'font-poppins text-xs leading-[17px]']) }}>
    @foreach ($lines as $line)
      @if (! $loop->first)
        <span class="md:hidden" aria-hidden="true"> · </span>
      @endif
      <span class="md:block">{{ $line }}</span>
    @endforeach
  </p>
@endif

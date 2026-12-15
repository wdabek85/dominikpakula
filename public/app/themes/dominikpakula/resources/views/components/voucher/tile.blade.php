{{--
  Kafel sekcji „Dlaczego voucher”.
  style: photo (zdjęcie w tle) | dark (ciemny z dużą liczbą) | light (jasny ze zdjęciem obok)
  wide:  2/3 szerokości rzędu na desktopie
--}}
@props(['tile'])

@php
  $wide = $tile['wide'];
  $isPhoto = $tile['style'] === 'photo';
  $isLight = $tile['style'] === 'light';

  $surface = match ($tile['style']) {
    'photo' => 'bg-primary min-h-[380px] justify-end lg:min-h-[330px]' . ($wide ? ' lg:justify-center' : ''),
    'light' => 'bg-[#eff2f7] lg:flex-row lg:items-center lg:min-h-[330px]',
    default => 'bg-primary justify-center lg:min-h-[330px]',
  };

  // Szeroki kafel ma na desktopie tekst po lewej, więc przyciemnienie idzie od lewej
  $overlay = $wide
    ? 'bg-[linear-gradient(180deg,rgba(25,18,30,0)_0%,rgba(25,18,30,0.1)_35%,rgba(25,18,30,0.85)_72%,rgba(25,18,30,0.95)_100%)] lg:bg-[linear-gradient(90deg,rgba(25,18,30,0.94)_0%,rgba(25,18,30,0.85)_55%,rgba(25,18,30,0.1)_100%)] xl:bg-[linear-gradient(90deg,rgba(25,18,30,0.94)_0%,rgba(25,18,30,0.8)_35%,rgba(25,18,30,0.1)_62%,rgba(25,18,30,0)_100%)]'
    : 'bg-[linear-gradient(180deg,rgba(25,18,30,0)_0%,rgba(25,18,30,0.1)_35%,rgba(25,18,30,0.85)_75%,rgba(25,18,30,0.95)_100%)]';
@endphp

<li class="relative flex flex-col overflow-hidden rounded-lg {{ $surface }} {{ $wide ? 'lg:col-span-2' : '' }}">
  @if ($isPhoto && $tile['image'])
    {!! $tile['image'] !!}
    <div class="absolute inset-0 {{ $overlay }}" aria-hidden="true"></div>
  @endif

  <div class="relative flex flex-col gap-2.5 p-6 lg:p-9 {{ $isLight ? 'order-2 lg:order-1 lg:flex-1 text-[#19121e]' : 'text-white' }} {{ $isPhoto && $wide ? 'lg:max-w-[400px] xl:max-w-[420px]' : '' }}">
    @if ($tile['number'])
      <p class="font-poppins font-medium text-[56px] leading-[60px] xl:text-[80px] xl:leading-[84px]">{{ $tile['number'] }}</p>
    @endif

    <h3 class="font-poppins font-medium text-xl leading-[26px] lg:text-2xl lg:leading-8">{{ $tile['title'] }}</h3>

    @if ($tile['text'])
      <p class="font-poppins text-base leading-6 {{ $isPhoto ? '' : 'opacity-80' }}">{{ $tile['text'] }}</p>
    @endif
  </div>

  @if ($isLight && $tile['image'])
    <div class="order-1 lg:order-2 h-[230px] lg:h-[330px] lg:w-[45%] lg:self-end xl:w-[400px] shrink-0">
      {!! $tile['image'] !!}
    </div>
  @endif
</li>

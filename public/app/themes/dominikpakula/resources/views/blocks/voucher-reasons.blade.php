<x-section>
  <div class="flex flex-col gap-3 max-w-[860px] mb-7 lg:mb-12">
    @if ($title)
      <x-heading>{{ $title }}</x-heading>
    @endif

    @if ($description)
      <p class="font-poppins text-base leading-6 text-[#19121e]/75">{{ $description }}</p>
    @endif
  </div>

  @if ($tiles)
    <ul class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6">
      @foreach ($tiles as $tile)
        <x-voucher.tile :tile="$tile" />
      @endforeach
    </ul>
  @endif
</x-section>

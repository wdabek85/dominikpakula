<x-section>
  <div class="flex flex-col lg:flex-row lg:items-end gap-6 lg:gap-20">
    @if ($title)
      <x-heading variant="display" class="lg:w-[600px] lg:shrink-0">{{ $title }}</x-heading>
    @endif

    <div class="flex flex-col items-start gap-5 lg:flex-1">
      @if ($text)
        <p class="font-poppins text-base leading-relaxed text-black">{{ $text }}</p>
      @endif

      <x-voucher.button :label="$buttonText" :arrow="false" size="lg" />
    </div>
  </div>
</x-section>

@extends('layouts.app')

@section('content')
  @include('sections.service.breadcrumbs')

  <article class="bg-white mx-auto max-w-[1440px] px-4 lg:px-20 py-8 lg:pt-4 lg:pb-12">

    {{-- Two-column grid: 7fr left + 3fr right, 40px gap horizontal, 16px vertical --}}
    <div class="lg:grid lg:grid-cols-[7fr_3fr] lg:gap-x-10 lg:gap-y-4">

      {{-- Lewa kolumna: header (social proof + zdjęcie) --}}
      <div class="lg:row-start-1 lg:col-start-1">
        @include('sections.service.header')
      </div>

      {{-- Sidebar: na mobile pod zdjęciem, na desktop sticky w prawej kolumnie --}}
      <aside class="mt-4 lg:mt-0 lg:row-span-2 lg:col-start-2 lg:row-start-1">
        <div class="lg:sticky lg:top-8">
          @include('sections.service.sidebar')
        </div>
      </aside>

      {{-- Content: Gutenberg bloki (różne per usługę) --}}
      <div class="mt-12 lg:mt-10 lg:col-start-1 flex flex-col gap-12 lg:gap-16">
        @php(the_content())

        @include('sections.service.related')
      </div>

    </div>
  </article>

  {{-- Sekcje full-width (wspólne dla wszystkich usług) --}}
  @include('sections.service.testimonials')
  @include('blocks.blog')

  {{-- Sticky bottom bar --}}
  @if ($price)
    <div
      id="sticky-price-bar"
      class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-white border-t border-gray-200 shadow-[0_-4px_12px_rgba(0,0,0,0.08)] translate-y-full transition-transform duration-300"
    >
      <div class="px-4 py-3 flex items-center justify-between gap-4">
        <div class="flex flex-col gap-0.5 min-w-0">
          <span class="font-poppins font-semibold text-sm text-black">
            {{ $sidebarTitle }}
          </span>
          <span class="font-poppins text-xl leading-none text-primary">
            {{ $price }}
          </span>
        </div>

        <button
          class="booking-trigger bg-primary flex items-center gap-2 rounded-sm px-4 py-2.5 text-white font-poppins text-sm leading-none hover:opacity-90 transition-opacity shrink-0 cursor-pointer"
          data-service="{{ $sidebarTitle }}"
        >
          <span>{{ $ctaLabel ?: $serviceTexts['booking'] }}</span>
          <x-icons.arrow-right class="size-4" />
        </button>
      </div>
    </div>
  @endif
@endsection

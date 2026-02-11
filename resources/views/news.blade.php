@extends('layouts.app')

@section('title', __('news.title'))

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .swiper-button-next,
        .swiper-button-prev {
            color: white;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            opacity: 1;
        }

        .swiper-pagination-bullet {
            background: white;
            opacity: 0.5;
        }

        .swiper-pagination-bullet-active {
            opacity: 1;
            background: #ef4444;
        }

        /* Gradient mask for slider text readability */
        .slider-mask {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0) 100%);
        }
    </style>
@endpush

@section('content')
    <!-- News Content -->
    <div class="flex-grow pt-24 pb-20 bg-gray-50">

        <!-- Hero Slider (Main News) -->
        @if($mainNews->count() > 0)
            <div class="container mx-auto px-6 mb-16">
                <div class="swiper mainNewsSwiper rounded-2xl overflow-hidden shadow-2xl h-[500px] md:h-[600px] relative">
                    <div class="swiper-wrapper">
                        @foreach($mainNews as $item)
                            <div class="swiper-slide relative">
                                <a href="/news/{{ $item->id }}" class="block w-full h-full group">
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title ?? '' }}"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">

                                    <!-- Overlay -->
                                    <div
                                        class="absolute inset-x-0 bottom-0 h-2/3 slider-mask flex flex-col justify-end p-8 md:p-12">
                                        <div class="max-w-4xl">
                                            <div class="text-red-500 font-bold uppercase tracking-widest text-sm mb-2">
                                                {{ __('news.main_news') ?? 'Main News' }}
                                            </div>
                                            <h2 class="text-3xl md:text-5xl font-bold text-white mb-4 leading-tight">
                                                {{ $item->getTranslation('title', app()->getLocale()) ?? '' }}
                                            </h2>
                                            <div class="text-gray-300 text-sm md:text-base font-medium flex items-center gap-4">
                                                <span>{{ $item->published_at ? $item->published_at->format('d.m.Y') : $item->created_at->format('d.m.Y') }}</span>
                                                <span class="w-1 h-1 bg-gray-500 rounded-full"></span>
                                                <span class="flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    {{ $item->views_count ?? 0 }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        @endif

        <!-- Other News Grid -->
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-gray-800 mb-10 uppercase tracking-wide border-l-4 border-red-600 pl-4">
                {{ __('news.latest_news') ?? 'Latest News' }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($otherNews as $item)
                    <a href="/news/{{ $item->id }}"
                        class="group flex flex-col bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 h-full">
                        <!-- Image -->
                        <div class="relative overflow-hidden aspect-[16/9] w-full">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title ?? '' }}"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                            <div
                                class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-lg text-xs font-bold text-gray-800 shadow-sm">
                                {{ $item->published_at ? $item->published_at->format('d.m.Y') : $item->created_at->format('d.m.Y') }}
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex flex-col flex-grow">
                            <h3
                                class="text-xl font-bold text-gray-900 mb-3 leading-snug group-hover:text-red-600 transition-colors">
                                {{ $item->getTranslation('title', app()->getLocale()) ?? '' }}
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4 leading-relaxed flex-grow">
                                {!! strip_tags($item->getTranslation('content', app()->getLocale()) ?? '') !!}
                            </p>

                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-50">
                                <span class="text-xs text-gray-400 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    {{ $item->views_count ?? 0 }}
                                </span>
                                <span
                                    class="text-red-600 font-semibold text-sm group-hover:translate-x-1 transition-transform inline-flex items-center">
                                    {{ __('news.read_more') ?? 'Read more' }}
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $otherNews->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var swiper = new Swiper(".mainNewsSwiper", {
                spaceBetween: 0,
                effect: "fade",
                centeredSlides: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
            });
        });
    </script>
@endpush
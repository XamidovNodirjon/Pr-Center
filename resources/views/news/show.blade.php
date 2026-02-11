@extends('layouts.app')

@section('title', $news->getTranslation('title', app()->getLocale()) ?? __('news.title'))

@push('styles')
    <style>
        .prose h1,
        .prose h2,
        .prose h3 {
            margin-bottom: 0.75rem;
            font-weight: 700;
            color: #1a1a1a;
        }

        .prose p {
            margin-bottom: 1.25rem;
            line-height: 1.75;
            color: #4a5568;
        }

        .prose ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .prose li {
            margin-bottom: 0.5rem;
        }

        .prose strong {
            color: #1a1a1a;
        }

        .prose img {
            border-radius: 0.5rem;
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
        }
    </style>
@endpush

@section('content')
    <!-- News Detail -->
    <div class="flex-grow pt-32 pb-20">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="mb-8">
                <a href="/news"
                    class="inline-flex items-center text-red-600 hover:text-red-700 font-medium transition-colors mb-6">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    {{ __('news.back_to_news') }}
                </a>
            </div>

            <div class="bg-white rounded-2xl ">
                <!-- Image at the top -->
                @if($news->image)
                    <div class="w-full aspect-video relative">
                        <img src="{{ asset('storage/' . $news->image) }}"
                            alt="{{ $news->getTranslation('title', app()->getLocale()) ?? '' }}"
                            class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-8 md:p-12">
                    <!-- Date & Views -->
                    <div class="text-gray-500 text-sm font-medium mb-4 flex items-center space-x-6">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            {{ $news->published_at ? $news->published_at->format('d.m.Y H:i') : $news->created_at->format('d.m.Y H:i') }}
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                            {{ $news->views_count }}
                        </div>
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-8">
                        {{ $news->getTranslation('title', app()->getLocale()) ?? '' }}
                    </h1>

                    <!-- Content -->
                    <div class="prose max-w-none text-gray-700">
                        {!! $news->getTranslation('content', app()->getLocale()) ?? '' !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', __('announcements.title'))

@section('content')
    <!-- Announcements Content -->
    <div class="flex-grow pt-32 pb-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-800 mb-16 uppercase tracking-wide">
                {{ __('announcements.title') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($announcements as $item)
                    <a href="/announcements/{{ $item->id }}" class="group cursor-pointer block">
                        <div class="relative overflow-hidden rounded-xl shadow-lg aspect-[4/3] mb-6 border-b-4 border-red-600">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title ?? '' }}"
                                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                        </path>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition duration-300"></div>
                            <!-- Badge -->
                            <div
                                class="absolute top-4 right-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                {{ __('announcements.important') }}
                            </div>
                        </div>
                        <div class="text-gray-500 text-sm mb-3 font-medium flex items-center gap-2">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            {{ $item->published_at ? $item->published_at->format('d.m.Y') : $item->created_at->format('d.m.Y') }}
                        </div>
                        <h3
                            class="text-xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-red-600 transition-colors duration-300">
                            {{ $item->getTranslation('title', app()->getLocale()) ?? '' }}
                        </h3>
                        <p class="text-gray-600 line-clamp-3 text-sm leading-relaxed">
                            {!! strip_tags($item->getTranslation('content', app()->getLocale()) ?? '') !!}
                        </p>
                    </a>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $announcements->links() }}
            </div>
        </div>
    </div>
@endsection
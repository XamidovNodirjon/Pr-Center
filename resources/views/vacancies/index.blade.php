@extends('layouts.app')

@section('title', __('vacancies.title'))

@section('content')
    <!-- Vacancies List -->
    <div class="flex-grow pt-32 pb-20">
        <div class="container mx-auto px-6 max-w-4xl">
            <h2 class="text-4xl font-bold text-center text-gray-800 mb-16 uppercase tracking-wide">
                {{ __('vacancies.vacancies') }}
            </h2>

            <div class="space-y-4">
                @forelse($vacancies as $vacancy)
                    <a href="/vacancies/{{ $vacancy->slug }}" class="block group">
                        <div
                            class="bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-300 p-6 flex items-center justify-between border border-gray-100 group-hover:border-red-100">
                            <div class="flex items-center gap-6">
                                <div
                                    class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-red-600 group-hover:bg-red-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <h3
                                    class="text-xl font-bold text-gray-800 group-hover:text-red-600 transition-colors uppercase tracking-wide">
                                    {{ $vacancy->getTranslation('title', app()->getLocale()) ?? '' }}
                                </h3>
                            </div>
                            <div class="text-gray-400 group-hover:translate-x-2 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center text-gray-500 py-12">
                        <p>{{ __('vacancies.no_vacancies') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $vacancies->links() }}
            </div>
        </div>
    </div>
@endsection
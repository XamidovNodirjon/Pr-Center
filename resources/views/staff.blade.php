@extends('layouts.app')

@section('title', __('staff.title'))

@section('content')
    <!-- Staff Content -->
    <div class="flex-grow pt-32 pb-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center text-gray-800 mb-16 uppercase tracking-wide">
                {{ __('staff.title') }}
            </h2>

            <!-- Team Members List -->
            <div class="flex flex-col gap-12 max-w-6xl mx-auto">
                @forelse($staffMembers as $member)
                    <div
                        class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 overflow-hidden flex flex-col md:flex-row group">

                        <!-- Image Column (Left) -->
                        <div class="md:w-1/3 lg:w-1/4 relative overflow-hidden">
                            <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->full_name }}"
                                class="w-full h-full object-cover min-h-[350px] transition-transform duration-700 group-hover:scale-105">
                        </div>

                        <!-- Content Column (Right) -->
                        <div class="p-8 md:p-10 md:w-2/3 lg:w-3/4 flex flex-col justify-center">
                            <div class="mb-6">
                                <h3 class="text-3xl font-bold text-gray-900 mb-2 leading-tight">{{ $member->full_name }}
                                </h3>
                                <p class="text-xl text-red-600 font-medium">{{ $member->position }}</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-y-6 gap-x-12 mb-8">
                                <!-- Department -->
                                <div class="flex items-start gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600 flex-shrink-0 mt-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">
                                            {{ __('staff.department') }}
                                        </p>
                                        <p class="text-gray-700 font-medium">{{ $member->department }}</p>
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="flex items-start gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600 flex-shrink-0 mt-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">
                                            {{ __('staff.phone') }}
                                        </p>
                                        <p class="text-gray-700 font-medium">{{ $member->phone ?? '-' }}</p>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="flex items-start gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600 flex-shrink-0 mt-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">
                                            {{ __('staff.email') }}
                                        </p>
                                        <p class="text-gray-700 font-medium">{{ $member->email ?? '-' }}</p>
                                    </div>
                                </div>

                                <!-- Website (Optional) -->
                                @if($member->website)
                                    <div class="flex items-start gap-4">
                                        <div
                                            class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600 flex-shrink-0 mt-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">
                                                {{ __('staff.website') }}
                                            </p>
                                            <a href="{{ $member->website }}" target="_blank"
                                                class="text-red-600 font-medium hover:underline break-all">{{ $member->website }}</a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if($member->file)
                                <div class="pt-6 border-t border-gray-100">
                                    <a href="{{ asset('storage/' . $member->file) }}" target="_blank"
                                        class="inline-flex items-center text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg px-6 py-3 transition-colors duration-200 shadow-md">
                                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        {{ __('staff.download_resume') }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 text-lg">
                        {{ __('staff.empty') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', $vacancy->getTranslation('title', app()->getLocale()) ?? __('vacancies.title'))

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
    </style>
@endpush

@section('content')
    <!-- Vacancy Detail -->
    <div class="flex-grow pt-32 pb-20">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="mb-12">
                <a href="/vacancies"
                    class="inline-flex items-center text-red-600 hover:text-red-700 font-medium transition-colors mb-6">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    {{ __('vacancies.back_to_list') }}
                </a>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight uppercase tracking-tight">
                    {{ $vacancy->getTranslation('title', app()->getLocale()) ?? '' }}
                </h1>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 border border-gray-100">
                <div class="prose max-w-none">
                    {!! $vacancy->getTranslation('description', app()->getLocale()) ?? '' !!}
                </div>

                <div class="mt-12 pt-8 border-t border-gray-100">
                    <h3 class="text-xl font-bold text-gray-800 mb-8 uppercase tracking-wide">{{ __('vacancies.apply') }}
                    </h3>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-lg mb-8">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-lg mb-8">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data"
                        class="max-w-xl">
                        @csrf
                        <input type="hidden" name="vacancy_id" value="{{ $vacancy->id }}">

                        <div class="space-y-6">
                            <div>
                                <label for="full_name"
                                    class="block text-sm font-medium text-gray-700 mb-1">{{ __('vacancies.form.full_name') }}</label>
                                <input type="text" name="full_name" id="full_name" required
                                    class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm"
                                    placeholder="Иванов Иван Иванович">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="phone"
                                        class="block text-sm font-medium text-gray-700 mb-1">{{ __('vacancies.form.phone') }}</label>
                                    <input type="tel" name="phone" id="phone" required
                                        class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm"
                                        placeholder="+998 90 123 45 67">
                                </div>
                                <div>
                                    <label for="email"
                                        class="block text-sm font-medium text-gray-700 mb-1">{{ __('vacancies.form.email') }}</label>
                                    <input type="email" name="email" id="email"
                                        class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm"
                                        placeholder="example@gmail.com">
                                </div>
                            </div>

                            <div>
                                <label for="resume"
                                    class="block text-sm font-medium text-gray-700 mb-1">{{ __('vacancies.form.resume') }}</label>
                                <input type="file" name="resume" id="resume" required accept=".pdf,.doc,.docx" class="w-full block w-full text-sm text-gray-500
                                              file:mr-4 file:py-2 file:px-4
                                              file:rounded-full file:border-0
                                              file:text-sm file:font-semibold
                                              file:bg-red-50 file:text-red-700
                                              hover:file:bg-red-100
                                            ">
                            </div>

                            <div>
                                <label for="message"
                                    class="block text-sm font-medium text-gray-700 mb-1">{{ __('vacancies.form.message') }}</label>
                                <textarea name="message" id="message" rows="4"
                                    class="w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 shadow-sm"></textarea>
                            </div>

                            <button type="submit"
                                class="inline-block px-8 py-3 bg-red-600 text-white font-medium rounded hover:bg-red-700 transition duration-300 uppercase tracking-wider shadow-md hover:shadow-lg">
                                {{ __('vacancies.form.submit') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
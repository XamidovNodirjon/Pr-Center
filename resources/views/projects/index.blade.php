@extends('layouts.app')

@section('title', __('projects.title'))

@section('content')
    <!-- Projects Header -->
    <div class="pt-32 pb-12 bg-white">
        <div class="container mx-auto px-6">
            <h1 class="text-4xl font-bold text-center text-gray-900 uppercase tracking-wide">
                {{ $currentCategory ? $currentCategory->getTranslation('name', app()->getLocale()) ?? $currentCategory->name : __('projects.all_projects') }}
            </h1>
            @if($currentCategory)
                <div class="w-20 h-1 bg-red-600 mx-auto mt-6"></div>
            @endif
        </div>
    </div>

    <!-- Categories Filter (Optional) -->
    <div class="bg-white border-b border-gray-100 sticky top-20 z-40">
        <div class="container mx-auto px-6 overflow-x-auto">
            <div class="flex space-x-8 py-4 justify-center min-w-max">
                <a href="/projects"
                    class="text-sm font-bold uppercase tracking-wider {{ !$currentCategory ? 'text-red-600' : 'text-gray-500 hover:text-gray-900' }} transition-colors">
                    {{ __('projects.all') }}
                </a>
                @foreach($categories as $category)
                    <a href="/projects?category={{ $category->id }}"
                        class="text-sm font-bold uppercase tracking-wider {{ $currentCategory && $currentCategory->id == $category->id ? 'text-red-600' : 'text-gray-500 hover:text-gray-900' }} transition-colors">
                        {{ $category->getTranslation('name', app()->getLocale()) ?? '' }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Projects Grid -->
    <div class="flex-grow py-12 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $project)
                    <div
                        class="group relative bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
                        <div class="relative aspect-[4/3] overflow-hidden">
                            <img src="{{ asset('storage/' . $project->image) }}"
                                alt="{{ $project->getTranslation('title', app()->getLocale()) ?? '' }}"
                                class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-center items-center text-center p-6">
                                <p
                                    class="text-red-500 text-xs font-bold uppercase tracking-widest mb-2 transform translate-y-4 group-hover:translate-y-0 transition duration-300">
                                    {{ $project->category->getTranslation('name', app()->getLocale()) ?? '' }}
                                </p>
                                <h3
                                    class="text-white text-xl font-bold mb-4 transform translate-y-4 group-hover:translate-y-0 transition duration-300 delay-75">
                                    {{ $project->getTranslation('title', app()->getLocale()) ?? '' }}
                                </h3>
                                @if($project->client)
                                    <p
                                        class="text-gray-300 text-sm transform translate-y-4 group-hover:translate-y-0 transition duration-300 delay-100">
                                        {{ __('projects.client') }}: {{ $project->client }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 text-gray-500">
                        {{ __('projects.no_projects') }}
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $projects->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
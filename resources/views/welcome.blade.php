@extends('layouts.app')

@section('title', 'Welcome')

@push('styles')
    <style>
        .slider-transition {
            transition: transform 0.7s ease-in-out;
        }
    </style>
@endpush

@section('content')
    <div class="relative w-full h-screen overflow-hidden" id="slider-container">
        <!-- Slider Wrapper -->
        <div class="flex h-full slider-transition" id="slider-wrapper">
            @foreach($sliders as $slider)
                <div class="w-full h-full flex-shrink-0 relative">
                    @if($slider->type === 'video' && $slider->video)
                        <video class="w-full h-full object-cover" autoplay muted loop playsinline>
                            <source src="{{ asset('storage/' . $slider->video) }}" type="video/mp4">
                        </video>
                    @else
                        <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}"
                            class="w-full h-full object-cover">
                    @endif
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <div class="text-center text-white px-4 max-w-4xl">
                            @if($slider->getTranslation('title', app()->getLocale()))
                                <h2 class="text-4xl md:text-6xl font-bold mb-4 tracking-tight animate-fade-in-up">
                                    {{ $slider->getTranslation('title', app()->getLocale()) }}
                                </h2>
                            @endif
                            @if($slider->getTranslation('description', app()->getLocale()))
                                <p class="text-lg md:text-2xl font-light opacity-90 animate-fade-in-up delay-100">
                                    {{ $slider->getTranslation('description', app()->getLocale()) }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Indicators -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-2">
            @foreach($sliders as $index => $slider)
                <button class="w-3 h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition indicator-btn"
                    data-index="{{ $index }}"></button>
            @endforeach
        </div>
    </div>

    <!-- About Us Section -->
    <section id="about" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <!-- Video Column (Left) -->
                <div class="w-full lg:w-1/2">
                    <div class="relative w-full aspect-video rounded-xl overflow-hidden shadow-2xl">
                        <iframe class="absolute top-0 left-0 w-full h-full"
                            src="https://www.youtube.com/embed/ZWJuld5C_S8?si=4APSgW9y_pvujCKB" title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>

                <!-- Content Column (Right) -->
                <div class="w-full lg:w-1/2">
                    <h2 class="text-3xl md:text-4xl font-bold mb-6 text-gray-900 uppercase tracking-wide">
                        {{ __('about.title') }}
                    </h2>
                    <div class="w-20 h-1 bg-red-600 mb-8"></div>

                    <p class="text-gray-600 text-lg leading-relaxed mb-6 font-light">
                        {{ __('about.description_1') }}
                    </p>

                    <p class="text-gray-600 text-lg leading-relaxed mb-8 font-light">
                        {{ __('about.description_2') }}
                    </p>

                    <a href="https://youtu.be/ZWJuld5C_S8?si=4APSgW9y_pvujCKB"
                        class="inline-block px-8 py-3 bg-red-600 text-white font-medium rounded hover:bg-red-700 transition duration-300 uppercase tracking-wider">
                        {{ __('about.read_more') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-16 uppercase tracking-wide">
                {{ __('statistics.title') }} <span class="text-gray-500 font-normal">(2018-{{ date('Y') }})</span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                @foreach($statistics as $stat)
                    <div class="stat-item group">
                        <div
                            class="w-16 h-16 mx-auto bg-gray-600 rounded-full flex items-center justify-center mb-6 text-white group-hover:bg-red-600 transition duration-300">
                            @if($stat->icon)
                                @svg($stat->icon, 'w-8 h-8')
                            @endif
                        </div>
                        <div class="text-4xl font-bold text-gray-800 mb-2 flex justify-center items-center">
                            <span class="count-up" data-target="{{ $stat->value }}">0</span><span>+</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2">
                            {{ $stat->getTranslation('title', app()->getLocale()) }}</h3>
                        <p class="text-gray-500 text-sm">{{ $stat->getTranslation('description', app()->getLocale()) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section id="news" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-16 uppercase tracking-wide">
                {{ __('home.news') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($news as $index => $item)
                    <a href="/news/{{ $item->id }}"
                        class="group cursor-pointer block opacity-0 news-item transition-all duration-1000 ease-out {{ $index % 2 == 0 ? '-translate-y-20' : 'translate-y-20' }}">
                        <div class="relative overflow-hidden rounded-xl shadow-lg aspect-[4/3] mb-6">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title ?? '' }}"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition duration-300"></div>
                        </div>
                        <div class="text-gray-500 text-sm mb-3 font-medium">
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

            <div class="text-center mt-12">
                <a href="/news"
                    class="inline-block px-8 py-3 border-2 border-600 text-red-600 font-medium rounded hover:bg-red-600 hover:text-white transition duration-300 uppercase tracking-wider">
                    {{ __('home.all_news') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Announcements Section -->
    <section id="announcements" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-16 uppercase tracking-wide">
                {{ __('announcements.title') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($announcements as $index => $item)
                    <!-- Assuming /announcements/{id} route will be created or used -->
                    <a href="/announcements"
                        class="group cursor-pointer block opacity-0 news-item transition-all duration-1000 ease-out {{ $index % 2 == 0 ? '-translate-y-20' : 'translate-y-20' }}">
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
                                Важно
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

            <div class="text-center mt-12">
                <a href="/announcements"
                    class="inline-block px-8 py-3 border-2 border-gray-800 text-gray-800 font-medium rounded hover:bg-gray-800 hover:text-white transition duration-300 uppercase tracking-wider">
                    {{ __('announcements.all_announcements') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Projects / Categories Section -->
    <section id="projects" class="py-0 mb-20"> <!-- Added mb-20 for spacing -->
        <div class="swiper categories-swiper pb-12 px-4">
            <div class="swiper-wrapper">
                @foreach($categories as $category)
                    <div class="swiper-slide h-[400px] relative group overflow-hidden rounded-2xl shadow-lg cursor-pointer">
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name ?? '' }}"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110">

                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>

                        <!-- Content -->
                        <div
                            class="absolute bottom-0 left-0 w-full p-8 translate-y-2 group-hover:translate-y-0 transition duration-500">
                            <h3 class="text-white text-2xl font-bold uppercase mb-2">
                                {{ $category->getTranslation('name', app()->getLocale()) ?? '' }}
                            </h3>
                            <div class="w-12 h-1 bg-red-600 mb-4 group-hover:w-20 transition-all duration-300"></div>
                            <span
                                class="inline-flex items-center text-white font-medium text-sm tracking-wider uppercase group-hover:text-red-500 transition-colors">
                                {{ __('projects.read_more') }}
                                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </span>
                        </div>

                        <a href="/projects?category={{ $category->id }}" class="absolute inset-0 z-10"></a>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next text-red-600"></div>
            <div class="swiper-button-prev text-red-600"></div>
        </div>
    </section>

@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .slider-transition {
            transition: transform 0.7s ease-in-out;
        }

        .swiper-pagination-bullet-active {
            background-color: #DC2626 !important;
            /* Tailwind red-600 */
        }

        /* Force horizontal layout */
        .categories-swiper .swiper-wrapper {
            display: flex;
            flex-direction: row;
        }

        .categories-swiper .swiper-slide {
            height: auto;
            display: flex;
            flex-direction: column;
        }
    </style>
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Swiper
            const swiper = new Swiper('.categories-swiper', {
                slidesPerView: 1,
                spaceBetween: 20,
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                    dynamicBullets: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                    1024: {
                        slidesPerView: 4,
                        spaceBetween: 30,
                    },
                },
            });

            // News Animation Logic
            const animatedItems = document.querySelectorAll('.news-item');

            const observerFn = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('opacity-0', '-translate-y-20', 'translate-y-20');
                        observerFn.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px'
            });

            animatedItems.forEach(item => {
                observerFn.observe(item);
            });

            // Hero Slider Logic
            const wrapper = document.getElementById('slider-wrapper');
            if (wrapper) {
                const slides = wrapper.children;
                const totalSlides = slides.length;
                let currentIndex = 0;
                let autoPlayInterval;

                const prevBtn = document.getElementById('prevBtn');
                const nextBtn = document.getElementById('nextBtn');
                const indicators = document.querySelectorAll('.indicator-btn');

                function updateSlider() {
                    wrapper.style.transform = `translateX(-${currentIndex * 100}%)`;
                    updateIndicators();
                }

                function updateIndicators() {
                    indicators.forEach((btn, idx) => {
                        if (idx === currentIndex) {
                            btn.classList.add('opacity-100', 'scale-125');
                            btn.classList.remove('opacity-50');
                        } else {
                            btn.classList.remove('opacity-100', 'scale-125');
                            btn.classList.add('opacity-50');
                        }
                    });
                }

                function nextSlide() {
                    currentIndex = (currentIndex + 1) % totalSlides;
                    updateSlider();
                }

                function prevSlide() {
                    currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                    updateSlider();
                }

                function startAutoPlay() {
                    autoPlayInterval = setInterval(nextSlide, 10000); // 10 seconds
                }

                function stopAutoPlay() {
                    clearInterval(autoPlayInterval);
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        stopAutoPlay();
                        nextSlide();
                        startAutoPlay();
                    });
                }

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        stopAutoPlay();
                        prevSlide();
                        startAutoPlay();
                    });
                }

                indicators.forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        stopAutoPlay();
                        currentIndex = parseInt(e.target.dataset.index);
                        updateSlider();
                        startAutoPlay();
                    });
                });

                if (totalSlides > 0) {
                    updateIndicators();
                    startAutoPlay();
                }
            } // end if wrapper

            // Statistics Counter Animation
            const counters = document.querySelectorAll('.count-up');
            const speed = 200; // The lower the slower

            const animateCounters = (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counter = entry.target;
                        const target = +counter.getAttribute('data-target');
                        const increment = target / speed;

                        const updateCount = () => {
                            const count = +counter.innerText;
                            if (count < target) {
                                counter.innerText = Math.ceil(count + increment);
                                setTimeout(updateCount, 20);
                            } else {
                                counter.innerText = target;
                            }
                        };
                        updateCount();
                        observer.unobserve(counter);
                    }
                });
            };

            const observer = new IntersectionObserver(animateCounters, {
                threshold: 0.5
            });

            counters.forEach(counter => {
                observer.observe(counter);
            });

            // Team Modal Logic (moved global variables and functions outside DOMContentLoaded)
            const teamModal = document.getElementById('teamModal');
            if (teamModal) {
                // ... logic handled by global functions or needs to be inside if scoped
            }
        });

        // Global functions for Modal (must be outside DOMContentLoaded to be accessible via onclick if used inline, or attached via event listeners)
        // Original code had them in global scope.
        const teamModal = document.getElementById('teamModal');
        const modalImage = document.getElementById('modalImage');
        const modalName = document.getElementById('modalName');
        const modalPosition = document.getElementById('modalPosition');
        const modalDept = document.getElementById('modalDept');
        const modalPhone = document.getElementById('modalPhone');
        const modalEmail = document.getElementById('modalEmail');
        const modalWebsite = document.getElementById('modalWebsite');
        const modalWebsiteRow = document.getElementById('modalWebsiteRow');
        const modalFileLink = document.getElementById('modalFileLink');
        const modalFileRow = document.getElementById('modalFileRow');

        function openTeamModal(memberJson) {
            const member = JSON.parse(memberJson);

            if (modalImage) modalImage.src = 'storage/' + member.image;
            if (modalName) modalName.innerText = member.full_name;
            if (modalPosition) modalPosition.innerText = member.position['ru'] || '';
            if (modalDept) modalDept.innerText = member.department['ru'] || '';
            if (modalPhone) modalPhone.innerText = member.phone || '-';
            if (modalEmail) modalEmail.innerText = member.email || '-';

            if (member.website && modalWebsite) {
                modalWebsite.innerText = member.website;
                modalWebsite.href = member.website;
                modalWebsiteRow.style.display = 'flex';
            } else if (modalWebsiteRow) {
                modalWebsiteRow.style.display = 'none';
            }

            if (member.file && modalFileLink) {
                modalFileLink.href = 'storage/' + member.file;
                modalFileRow.style.display = 'block';
            } else if (modalFileRow) {
                modalFileRow.style.display = 'none';
            }

            if (teamModal) {
                teamModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeTeamModal() {
            const teamModal = document.getElementById('teamModal');
            if (teamModal) {
                teamModal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }
    </script>
@endpush
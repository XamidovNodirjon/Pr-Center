@php
    $isHome = request()->is('/');
    // Initial State
    $navClass = $isHome ? 'text-white' : 'text-gray-900';
    $logoBg = 'bg-red-600';
    $linkClass = $isHome ? 'text-white' : 'text-gray-600';
    $hoverClass = $isHome ? 'hover:text-red-500' : 'hover:text-red-600';
    $langClass = $isHome ? 'text-white' : 'text-gray-500';
    $mobileBtnClass = $isHome ? 'text-white' : 'text-gray-800';
@endphp

<style>
    /* Scrolled State Styles */
    #navbar.scrolled {
        background-color: rgba(0, 0, 0, 0.6);
        /* Black with 60% opacity */
        backdrop-filter: blur(12px);
        /* Blur effect */
        padding-top: 0.75rem;
        /* py-3 */
        padding-bottom: 0.75rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }

    /* Force text white when scrolled for better contrast on dark bg */
    #navbar.scrolled .nav-text,
    #navbar.scrolled .nav-link,
    #navbar.scrolled .mobile-btn {
        color: #ffffff !important;
    }

    #navbar.scrolled .nav-link:hover {
        color: #ef4444 !important;
        /* Tailwind red-500 */
    }
</style>

<nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 py-5">
    <div class="container mx-auto px-6 flex items-center justify-between">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-2 relative z-50 group/logo">
            <img src="/logo/pr-logo.png" alt="PR Center Logo"
                class="h-16 w-auto object-contain transition-transform duration-300 group-hover/logo:scale-105">
        </a>

        <!-- Desktop Menu -->
        <div
            class="hidden lg:flex items-center space-x-8 text-[13px] font-bold tracking-widest uppercase transition-colors {{ $linkClass }} nav-text">
            <div class="relative group">
                <button class="flex items-center gap-1 transition-colors py-2 nav-link uppercase {{ $hoverClass }}">
                    {{ __('navbar.about') }}
                    <svg class="w-3 h-3 group-hover:rotate-180 transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div
                    class="absolute top-full left-0 bg-white min-w-[200px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 py-2 shadow-xl border border-gray-100 rounded-b-lg">
                    <a href="/#about"
                        class="block px-4 py-2 hover:bg-gray-50 hover:text-red-600 transition-colors text-gray-600 uppercase">{{ __('navbar.about') }}</a>
                    <a href="/leadership"
                        class="block px-4 py-2 hover:bg-gray-50 hover:text-red-600 transition-colors text-gray-600 uppercase">{{ __('navbar.leadership') }}</a>
                    <a href="/staff"
                        class="block px-4 py-2 hover:bg-gray-50 hover:text-red-600 transition-colors text-gray-600 uppercase">{{ __('navbar.staff') }}</a>
                </div>
            </div>
            <a href="/vacancies"
                class="transition-colors py-2 nav-link uppercase {{ $hoverClass }}">{{ __('navbar.career') }}</a>
            <a href="/projects"
                class="transition-colors py-2 nav-link uppercase {{ $hoverClass }}">{{ __('navbar.projects') }}
            </a>
            <div class="relative group">
                <button class="flex items-center gap-1 transition-colors py-2 nav-link uppercase {{ $hoverClass }}">
                    {{ __('navbar.press_center') }}
                    <svg class="w-3 h-3 group-hover:rotate-180 transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div
                    class="absolute top-full left-0 bg-white min-w-[200px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 py-2 shadow-xl border border-gray-100 rounded-b-lg">
                    <a href="/news"
                        class="block px-4 py-2 hover:bg-gray-50 hover:text-red-600 transition-colors text-gray-600 uppercase">{{ __('navbar.news') }}</a>
                    <a href="/announcements"
                        class="block px-4 py-2 hover:bg-gray-50 hover:text-red-600 transition-colors text-gray-600 uppercase">{{ __('navbar.announcements') }}</a>
                </div>
            </div>
            <a href="/contacts"
                class="transition-colors py-2 nav-link uppercase {{ $hoverClass }}">{{ __('navbar.contacts') }}</a>
        </div>

        <!-- Right Side Actions (Map + Lang + Mobile Menu) -->
        <div class="flex items-center gap-4">
            <!-- Map Icon -->
            <a href="https://panel.titf.uz/uzbekistan-map" target="_blank"
                class="hidden lg:flex items-center justify-center transition-colors nav-link {{ $hoverClass }} {{ $isHome ? 'text-white' : 'text-gray-600' }} nav-text"
                title="Uzbekistan Map">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7">
                    </path>
                </svg>
            </a>

            <!-- Language Selector -->
            <div
                class="relative group flex items-center space-x-2 text-xs font-bold cursor-pointer tracking-wider transition-colors {{ $langClass }} nav-text">
                <div class="flex items-center transition py-3 nav-link {{ $hoverClass }}">
                    <span>{{ strtoupper(app()->getLocale()) }}</span>
                    <svg class="w-3 h-3 ml-1 group-hover:rotate-180 transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>

                <!-- Language Dropdown -->
                <div
                    class="absolute top-full right-0 bg-white min-w-[80px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 py-2 shadow-xl text-center border border-gray-100 rounded-b-lg">
                    <a href="{{ route('locale.switch', 'uz') }}"
                        class="block px-4 py-2 hover:bg-gray-50 hover:text-red-600 transition-colors {{ app()->getLocale() === 'uz' ? 'text-red-600 font-bold' : 'text-gray-500' }}">UZ</a>
                    <a href="{{ route('locale.switch', 'ru') }}"
                        class="block px-4 py-2 hover:bg-gray-50 hover:text-red-600 transition-colors {{ app()->getLocale() === 'ru' ? 'text-red-600 font-bold' : 'text-gray-500' }}">RU</a>
                    <a href="{{ route('locale.switch', 'en') }}"
                        class="block px-4 py-2 hover:bg-gray-50 hover:text-red-600 transition-colors {{ app()->getLocale() === 'en' ? 'text-red-600 font-bold' : 'text-gray-500' }}">EN</a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn"
                    class="lg:hidden focus:outline-none ml-4 relative z-50 transition-colors mobile-btn {{ $mobileBtnClass }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu"
        class="fixed inset-0 bg-white z-40 transform translate-x-full transition-transform duration-300 lg:hidden pt-24 pb-10 px-6 overflow-y-auto">
        <div class="flex flex-col space-y-4">
            <!-- About Dropdown (Mobile) -->
            <div class="border-b border-gray-100 pb-4">
                <button onclick="toggleMobileSubmenu('about-submenu')"
                    class="flex items-center justify-between w-full text-lg font-bold text-gray-800 uppercase tracking-widest mb-2">
                    {{ __('navbar.about') }}
                    <svg id="about-submenu-arrow" class="w-4 h-4 transition-transform duration-300 transform"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="about-submenu" class="hidden flex-col space-y-3 pl-4 mt-2">
                    <a href="/#about" class="text-gray-600 hover:text-red-600 uppercase text-sm font-medium block"
                        onclick="closeMobileMenu()">{{ __('navbar.about') }}</a>
                    <a href="/leadership" class="text-gray-600 hover:text-red-600 uppercase text-sm font-medium block"
                        onclick="closeMobileMenu()">{{ __('navbar.leadership') }}</a>
                    <a href="/staff" class="text-gray-600 hover:text-red-600 uppercase text-sm font-medium block"
                        onclick="closeMobileMenu()">{{ __('navbar.staff') }}</a>
                </div>
            </div>

            <a href="/vacancies"
                class="text-lg font-bold text-gray-800 uppercase tracking-widest border-b border-gray-100 pb-4"
                onclick="closeMobileMenu()">{{ __('navbar.career') }}</a>
            <a href="/projects"
                class="text-lg font-bold text-gray-800 uppercase tracking-widest border-b border-gray-100 pb-4"
                onclick="closeMobileMenu()">{{ __('navbar.projects') }}</a>
            <a href="#" class="text-lg font-bold text-gray-800 uppercase tracking-widest border-b border-gray-100 pb-4"
                onclick="closeMobileMenu()">{{ __('navbar.portfolio') }}</a>

            <!-- Press Center Dropdown (Mobile) -->
            <div class="border-b border-gray-100 pb-4">
                <button onclick="toggleMobileSubmenu('press-submenu')"
                    class="flex items-center justify-between w-full text-lg font-bold text-gray-800 uppercase tracking-widest mb-2">
                    {{ __('navbar.press_center') }}
                    <svg id="press-submenu-arrow" class="w-4 h-4 transition-transform duration-300 transform"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="press-submenu" class="hidden flex-col space-y-3 pl-4 mt-2">
                    <a href="/news" class="text-gray-600 hover:text-red-600 uppercase text-sm font-medium block"
                        onclick="closeMobileMenu()">{{ __('navbar.news') }}</a>
                    <a href="/announcements"
                        class="text-gray-600 hover:text-red-600 uppercase text-sm font-medium block"
                        onclick="closeMobileMenu()">{{ __('navbar.announcements') }}</a>
                </div>
            </div>

            <a href="/#contacts"
                class="text-lg font-bold text-gray-800 uppercase tracking-widest border-b border-gray-100 pb-4"
                onclick="closeMobileMenu()">{{ __('navbar.contacts') }}</a>
        </div>
    </div>
</nav>

<script>
    // Scroll Effect
    document.addEventListener('scroll', function () {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Mobile Menu Logic
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    let isMenuOpen = false;

    // We can't easily change the SVG inside the button without recreating it, 
    // so let's toggle a class or just manage the menu visibility.
    // For a better UX, we might want to swap the icon to an 'X' close icon.

    mobileBtn.addEventListener('click', function () {
        isMenuOpen = !isMenuOpen;
        if (isMenuOpen) {
            mobileMenu.classList.remove('translate-x-full');
            // Change icon to X
            mobileBtn.innerHTML = `
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            `;
            // Force dark color for visibility if not scrolled
            mobileBtn.classList.remove('text-white');
            mobileBtn.classList.add('text-gray-900');
        } else {
            closeMobileMenu();
        }
    });

    function closeMobileMenu() {
        isMenuOpen = false;
        mobileMenu.classList.add('translate-x-full');
        // Revert icon to Hamburger
        mobileBtn.innerHTML = `
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        `;

        // Restore original color logic based on scroll/page
        const isHome = {{ request()->is('/') ? 'true' : 'false' }};
        const isScrolled = window.scrollY > 50;

        if (isHome && !isScrolled) {
            mobileBtn.classList.add('text-white');
            mobileBtn.classList.remove('text-gray-900');
        } else {
            mobileBtn.classList.add('text-gray-900'); // or whatever the default dark class was
            mobileBtn.classList.remove('text-white');
        }
    }

    function toggleMobileSubmenu(id) {
        const submenu = document.getElementById(id);
        const arrow = document.getElementById(id + '-arrow');

        submenu.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }
</script>
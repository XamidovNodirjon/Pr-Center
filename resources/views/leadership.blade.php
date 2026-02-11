@extends('layouts.app')

@section('title', __('leadership.title'))

@section('content')
    <!-- Leadership Content -->
    <div class="flex-grow pt-32 pb-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-12 uppercase tracking-wide border-l-4 border-blue-900 pl-4">
                {{ __('leadership.title') }}
            </h2>

            <!-- Team Members List -->
            <div class="flex flex-col gap-8">
                @foreach($teamMembers as $member)
                    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden flex flex-col md:flex-row p-6 md:p-8 gap-8 items-start">
                        
                        <!-- Left: Image -->
                        <div class="flex-shrink-0 mx-auto md:mx-0">
                            <div class="w-48 h-48 rounded-full overflow-hidden border-4 border-gray-100 shadow-sm relative">
                                @if($member->image)
                                    <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->full_name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                        <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Center: Info & Bio Button -->
                        <div class="flex-1 text-center md:text-left flex flex-col justify-center min-h-[190px]">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2 leading-tight">
                                {{ $member->full_name }}
                            </h3>
                            <p class="text-gray-600 font-medium mb-6 leading-normal">
                                {{ $member->getTranslation('position', app()->getLocale()) }}
                            </p>

                            @if(!empty($member->biography))
                                <div>
                                    <button onclick="openBioModal('{{ $member->id }}')" 
                                        class="inline-block bg-blue-900 hover:bg-blue-800 text-white font-medium py-2 px-6 rounded transition-colors duration-200">
                                        {{ __('leadership.biography_btn') }}
                                    </button>
                                </div>
                            @endif
                        </div>

                        <!-- Right: Contacts -->
                        <div class="w-full md:w-1/3 lg:w-1/4 border-t md:border-t-0 md:border-l border-gray-100 mt-6 md:mt-0 pt-6 md:pt-0 md:pl-8 flex flex-col justify-center gap-4 text-sm">
                            
                            <!-- Phone -->
                            @if($member->phone)
                            <div class="flex items-start gap-3">
                                <span class="text-blue-900 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                <a href="tel:{{ $member->phone }}" class="text-gray-700 hover:text-blue-900 transition-colors">{{ $member->phone }}</a>
                            </div>
                            @endif

                            <!-- Email -->
                            @if($member->email)
                            <div class="flex items-start gap-3">
                                <span class="text-blue-900 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                <a href="mailto:{{ $member->email }}" class="text-gray-700 hover:text-blue-900 transition-colors">{{ $member->email }}</a>
                            </div>
                            @endif

                            <!-- Website -->
                            @if($member->website)
                            <div class="flex items-start gap-3">
                                <span class="text-blue-900 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                </span>
                                <a href="{{ $member->website }}" target="_blank" class="text-gray-700 hover:text-blue-900 transition-colors break-all">{{ $member->website }}</a>
                            </div>
                            @endif

                             <!-- Address -->
                             @if($member->address)
                             <div class="flex items-start gap-3">
                                 <span class="text-blue-900 mt-0.5">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                 </span>
                                 <span class="text-gray-700">{{ $member->getTranslation('address', app()->getLocale()) }}</span>
                             </div>
                             @endif

                             <!-- Reception Days -->
                             @if($member->reception_days)
                             <div class="flex items-start gap-3">
                                 <span class="text-blue-900 mt-0.5">
                                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                 </span>
                                 <span class="text-gray-700">{{ $member->getTranslation('reception_days', app()->getLocale()) }}</span>
                             </div>
                             @endif

                        </div>
                    </div>

                    <!-- Hidden Bio Content Storage -->
                    <template id="bio-content-{{ $member->id }}">
                        <div class="bio-header mb-8 text-center border-b border-gray-100 pb-6">
                            <h3 class="text-2xl md:text-3xl font-bold text-blue-900 mb-2">{{ $member->full_name }}</h3>
                            <p class="text-gray-600 text-lg italic">{{ $member->getTranslation('position', app()->getLocale()) }}</p>
                        </div>
                        <div class="prose max-w-none text-gray-700 text-justify leading-relaxed">
                            {!! $member->getTranslation('biography', app()->getLocale()) !!}
                        </div>
                    </template>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Universal Bio Modal -->
    <div id="bioModal" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Background backdrop -->
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-filter backdrop-blur-sm" 
             onclick="closeBioModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-4xl max-h-[90vh] flex flex-col">
                
                <!-- Header -->
                <div class="relative bg-white px-4 py-6 sm:px-8 border-b border-gray-100 flex items-center justify-center">
                    <!-- Title with lines -->
                    <div class="flex items-center gap-4 w-full justify-center">
                        <div class="h-[2px] bg-blue-900 w-16 md:w-24"></div>
                        <h3 class="text-xl md:text-2xl font-bold text-gray-800 uppercase tracking-widest text-center" id="modal-title">
                            {{ __('leadership.biography_btn') }}
                        </h3>
                        <div class="h-[2px] bg-blue-900 w-16 md:w-24"></div>
                    </div>

                    <!-- Close Button (Top Right) -->
                    <button type="button" class="absolute right-4 top-4 md:right-6 md:top-6 text-gray-400 hover:text-gray-500 focus:outline-none" onclick="closeBioModal()">
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="px-6 py-6 sm:px-10 sm:py-8 overflow-y-auto flex-grow" id="modal-body-content">
                    <!-- Content injected via JS -->
                </div>
                
                <!-- Footer (Optional, likely not needed if designing like image, but good for mobile) -->
                <!-- Removed standard footer to match clean look, relying on top X -->
            </div>
        </div>
    </div>

    <script>
        function openBioModal(memberId) {
            const modal = document.getElementById('bioModal');
            const contentContainer = document.getElementById('modal-body-content');
            const template = document.getElementById('bio-content-' + memberId);
            
            if(template) {
                // Clear previous content
                contentContainer.innerHTML = '';
                // Clone template content and append
                const clone = template.content.cloneNode(true);
                contentContainer.appendChild(clone);
                
                // Show modal
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden'); // Prevent background scrolling
            }
        }

        function closeBioModal() {
            const modal = document.getElementById('bioModal');
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Close on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeBioModal();
            }
        });
    </script>
@endsection
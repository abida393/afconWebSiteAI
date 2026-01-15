<div class="relative w-full h-[600px] flex items-center justify-center overflow-hidden bg-gray-900">
    <!-- Background Video -->
    <div class="absolute inset-0 z-0">
        <video autoplay muted loop playsinline class="w-full h-full object-cover opacity-100">
            <source src="/nnnnnnnnnnnnnnnnnnnn.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <!-- Dark Overlay -->
        <div class="absolute inset-0 bg-blue-900/40 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-transparent to-black/30"></div>
    </div>

    <!-- Content -->
    <div
        class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center animate-intro-fade">

        <div class="flex flex-col md:flex-row items-center gap-6 md:gap-8 mb-6 animate-fade-in-up">
            <!-- Logo -->
            <img src="/images/afcon2025_logo_land_color-v1.webp" alt="CAF Africa Cup of Nations Morocco 25"
                class="h-28 md:h-40 object-contain drop-shadow-2xl filter brightness-110" />

            <!-- Vertical Divider (Hidden on mobile) -->
            <div class="hidden md:block w-px h-24 bg-gradient-to-b from-transparent via-white/50 to-transparent"></div>

            <!-- Text -->
            <div class="text-left">
                <h1
                    class="text-5xl md:text-7xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-amber-100 to-white tracking-widest font-sans drop-shadow-lg animate-text-shimmer bg-[length:200%_auto]">
                    AFCON 2025
                </h1>
                <p
                    class="text-white/80 font-light tracking-[0.2em] text-sm md:text-base uppercase mt-1 animate-slide-in-right">
                    Kingdom of Light
                </p>
            </div>
        </div>

        <p
            class="mt-8 text-lg md:text-2xl text-white font-light tracking-wide max-w-3xl drop-shadow-lg leading-relaxed animate-fade-in-up delay-300">
            <span class="block text-amber-400 font-medium mb-2">The Wait is Over.</span>
            Plan your <span class="font-bold border-b border-white/30 pb-0.5">legendary journey</span> to Morocco 2025.
            AI-powered itineraries for the ultimate football celebration.
        </p>

        <!-- Optional: Animated scroll down indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce flex flex-col items-center gap-2 opacity-70 hover:opacity-100 transition-opacity cursor-pointer"
            onclick="document.querySelector('#road-to-rabat').scrollIntoView({behavior: 'smooth'})">
            <span class="text-xs uppercase tracking-widest text-white/70">Start Planning</span>
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3">
                </path>
            </svg>
        </div>
    </div>
</div>

<style>
    /* Intro fade out animation */
    /* Total duration 5s: 3s visible, 2s fade out */
    @keyframes introFade {
        0% {
            opacity: 1;
            visibility: visible;
        }

        60% {
            opacity: 1;
            visibility: visible;
        }

        /* Stays visible for ~3s (60% of 5s) */
        100% {
            opacity: 0;
            visibility: hidden;
        }
    }

    .animate-intro-fade {
        animation: introFade 5s ease-out forwards;
    }

    @keyframes text-shimmer {
        0% {
            background-position: 0% 50%;
        }

        100% {
            background-position: 100% 50%;
        }
    }

    .animate-text-shimmer {
        animation: text-shimmer 4s linear infinite;
    }

    .animate-fade-in-up {
        animation: fadeInUp 1s ease-out forwards;
        opacity: 0;
    }

    .animate-slide-in-right {
        animation: slideInRight 1s ease-out forwards;
        opacity: 0;
        transform: translateX(-20px);
    }

    .delay-300 {
        animation-delay: 0.3s;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>
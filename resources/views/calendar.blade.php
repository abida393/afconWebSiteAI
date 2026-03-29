<x-app-layout>
    <!-- Page Container with API Data -->
    <div class="min-h-screen bg-gradient-to-b from-slate-50 to-white font-sans antialiased" 
         x-data='calendarApp(@json($matches))'>

        <!-- Animated Background Pattern -->
        <div class="fixed inset-0 overflow-hidden z-0">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-[#b8860b]/5 to-[#c1272d]/5 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-tr from-[#c1272d]/5 to-[#0a1f18]/5 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full opacity-5">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_30%,_#b8860b_0px,_transparent_1px)] bg-[length:40px_40px]"></div>
            </div>
        </div>

        <!-- Header Section -->
        <div class="relative z-20 bg-gradient-to-b from-white to-transparent border-b border-gray-100/50 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    <div>
                        <h1 class="text-4xl md:text-6xl font-bold tracking-tight mb-2">
                            <span class="text-slate-900">Match</span>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#b8860b] to-[#daa520] ml-2">Schedule</span>
                        </h1>
                        <p class="text-slate-500 text-lg">AFCON 2025 • Morocco 🇲🇦 • Follow every kick</p>
                    </div>
                    
                    <!-- Stats Widget -->
                    <div class="flex items-center gap-4 bg-white/80 backdrop-blur-md rounded-2xl px-6 py-4 border border-gray-200/50 shadow-sm">
                        <div class="text-center px-4 border-r border-gray-200">
                            <div class="text-2xl font-bold text-slate-800">24</div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Teams</div>
                        </div>
                        <div class="text-center px-4 border-r border-gray-200">
                            <div class="text-2xl font-bold text-slate-800">52</div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Matches</div>
                        </div>
                        <div class="text-center px-4">
                            <div class="text-2xl font-bold text-slate-800">6</div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Cities</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            
            <!-- Control Bar -->
            <div class="sticky top-4 z-30 mb-8 bg-white/90 backdrop-blur-xl rounded-2xl border border-gray-200/50 p-4 shadow-lg">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <!-- Quick Filters -->
                    <div class="flex items-center gap-2">
                        <button @click="filter = 'all'" 
                                :class="filter === 'all' ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-50'" 
                                class="px-6 py-2.5 rounded-xl font-semibold text-sm transition-all duration-200 border border-gray-200">
                            All Matches
                        </button>
                        <button @click="filter = 'group'" 
                                :class="filter === 'group' ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-50'" 
                                class="px-6 py-2.5 rounded-xl font-semibold text-sm transition-all duration-200 border border-gray-200">
                            Group Stage
                        </button>
                        <button @click="filter = 'knockout'" 
                                :class="filter === 'knockout' ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-50'" 
                                class="px-6 py-2.5 rounded-xl font-semibold text-sm transition-all duration-200 border border-gray-200">
                            Knockout Phase
                        </button>
                    </div>


                </div>
            </div>

            <!-- Loading State -->
            <div x-show="loading" class="flex flex-col items-center justify-center py-32">
                <div class="relative">
                    <div class="animate-spin rounded-full h-20 w-20 border-[3px] border-gray-200 border-t-[#b8860b]"></div>
                    <div class="absolute inset-0 animate-ping rounded-full h-20 w-20 border-[3px] border-[#b8860b]/30"></div>
                </div>
                <p class="mt-6 text-slate-500 font-medium">Loading match schedule...</p>
                <p class="text-sm text-slate-400 mt-2">Syncing with official AFCON database</p>
            </div>

            <!-- Schedule Content -->
            <div x-show="!loading" x-transition.opacity>
                <!-- Days Navigation -->
                <div class="flex items-center gap-2 mb-8 overflow-x-auto pb-4">
                    <template x-for="(day, index) in filteredMatches" :key="index">
                        <button @click="activeDay = day.date"
                                :class="activeDay === day.date ? 'bg-slate-900 text-white scale-105 shadow-lg' : 'bg-white text-slate-600 hover:bg-slate-50'"
                                class="flex-shrink-0 px-6 py-3 rounded-xl font-semibold text-sm transition-all duration-200 border border-gray-200 whitespace-nowrap">
                            <span x-text="new Date(day.date).toLocaleDateString('en-US', { weekday: 'short' })"></span>
                            <span class="ml-2 font-normal" x-text="new Date(day.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })"></span>
                            <template x-if="day.is_today">
                                <span class="ml-2 px-2 py-0.5 bg-[#c1272d] text-white text-[10px] rounded-full animate-pulse">Live</span>
                            </template>
                        </button>
                    </template>
                </div>

                <!-- Matches Grid -->
                <div class="space-y-6">
                    <template x-for="day in filteredMatches" :key="day.date">
                        <div x-show="activeDay === day.date" x-transition:enter.scale.80>
                            <!-- Date Header -->
                            <div class="flex items-center gap-4 mb-6">
                                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                                <div class="flex items-center gap-3">
                                    <div class="w-3 h-3 rounded-full bg-[#b8860b]"></div>
                                    <h2 class="text-xl font-bold text-slate-800" x-text="new Date(day.date).toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' })"></h2>
                                </div>
                                <div class="h-px flex-1 bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                            </div>

                            <!-- Matches -->
                            <div class="grid gap-4 md:grid-cols-2">
                                <template x-for="match in day.matches" :key="match.id">
                                    <div class="group relative bg-gradient-to-br from-white to-slate-50 rounded-2xl border border-gray-200/50 p-6 hover:border-[#b8860b]/30 hover:shadow-xl transition-all duration-300 overflow-hidden">
                                        <!-- Background Pattern -->
                                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[#b8860b]/5 to-transparent rounded-full -translate-y-16 translate-x-16"></div>
                                        
                                        <!-- Match Status Badge -->
                                        <div class="absolute top-4 right-4">
                                            <template x-if="match.status === 'FT'">
                                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full uppercase tracking-wider">Final</span>
                                            </template>
                                            <template x-if="match.status === 'LIVE'">
                                                <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full uppercase tracking-wider animate-pulse flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 bg-red-600 rounded-full animate-ping"></span>
                                                    Live
                                                </span>
                                            </template>
                                            <template x-if="match.status === 'UPCOMING'">
                                                <span class="px-3 py-1 bg-blue-100 text-blue-600 text-xs font-bold rounded-full uppercase tracking-wider">Upcoming</span>
                                            </template>
                                        </div>

                                        <!-- Stage Badge -->
                                        <div class="inline-flex items-center gap-2 mb-4">
                                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider" x-text="match.stage"></span>
                                            <span class="text-xs text-slate-400" x-text="match.group ? '• ' + match.group : ''"></span>
                                        </div>

                                        <!-- Teams & Score -->
                                        <div class="flex items-center justify-between mb-4">
                                            <!-- Home Team -->
                                            <div class="flex items-center gap-4 w-[40%]">
                                                <div class="relative">
                                                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-slate-100 to-white flex items-center justify-center shadow-sm border border-slate-200 overflow-hidden">
                                                        <img :src="match.home_flag" :alt="match.home_team" class="w-full h-full object-cover">
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-800 text-lg" x-text="match.home_team"></div>
                                                    <div class="text-sm text-slate-500 mt-1" x-text="match.home_abbr"></div>
                                                </div>
                                            </div>

                                            <!-- Score / Time -->
                                            <div class="flex flex-col items-center justify-center mx-4">
                                                <template x-if="match.status === 'FT' || match.status === 'LIVE'">
                                                    <div class="flex flex-col items-center">
                                                        <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-inner">
                                                            <span class="text-3xl font-black text-slate-900" x-text="match.score_home"></span>
                                                            <span class="text-slate-300 text-xl">:</span>
                                                            <span class="text-3xl font-black text-slate-900" x-text="match.score_away"></span>
                                                        </div>
                                                        <!-- Penalties -->
                                                        <template x-if="match.penalties_home !== null">
                                                            <div class="mt-1 flex items-center gap-1 text-xs font-bold text-slate-500 uppercase tracking-widest">
                                                                <span>(</span>
                                                                <span x-text="match.penalties_home"></span>
                                                                <span>-</span>
                                                                <span x-text="match.penalties_away"></span>
                                                                <span>) PEN</span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template x-if="match.status !== 'FT' && match.status !== 'LIVE'">
                                                    <div class="bg-slate-900 text-white px-6 py-3 rounded-xl font-bold text-lg tracking-wider">
                                                        <span x-text="match.time"></span>
                                                    </div>
                                                </template>
                                            </div>

                                            <!-- Away Team -->
                                            <div class="flex items-center gap-4 w-[40%] justify-end text-right">
                                                <div>
                                                    <div class="font-bold text-slate-800 text-lg" x-text="match.away_team"></div>
                                                    <div class="text-sm text-slate-500 mt-1" x-text="match.away_abbr"></div>
                                                </div>
                                                <div class="relative">
                                                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-slate-100 to-white flex items-center justify-center shadow-sm border border-slate-200 overflow-hidden">
                                                        <img :src="match.away_flag" :alt="match.away_team" class="w-full h-full object-cover">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Footer -->
                                        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                                            <div class="flex items-center gap-2 text-sm text-slate-500">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                <span x-text="match.venue"></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <button class="p-2 text-slate-400 hover:text-[#b8860b] transition-colors">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                </button>

                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Empty State -->
                <div x-show="filteredMatches.length === 0 && !loading" class="text-center py-20">
                    <div class="w-24 h-24 mx-auto mb-6 text-slate-300">
                        <svg class="w-full h-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-700 mb-2">No matches found</h3>
                    <p class="text-slate-500">Try selecting a different filter or check back later for updates.</p>
                </div>
            </div>
        </div>


    </div>

    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Smooth animations */
        .match-card-enter {
            opacity: 0;
            transform: translateY(10px);
        }
        .match-card-enter-active {
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        
        /* Gradient text animation */
        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient-shift 3s ease infinite;
        }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('calendarApp', (initialMatches) => ({
                matches: initialMatches,
                loading: false,
                filter: 'all',
                activeDay: null,
                init() {
                    // Set first day as active on load
                    if (this.matches.length > 0) {
                        this.activeDay = this.matches[0].date;
                    }
                },
                get filteredMatches() {
                    if (this.filter === 'all') return this.matches;
                    return this.matches.filter(day => {
                        return day.matches.some(match => {
                            if (this.filter === 'group') return match.stage === 'Group Stage';
                            if (this.filter === 'knockout') return match.stage !== 'Group Stage';
                            return true;
                        });
                    });
                }
            }));
        });
    </script>
</x-app-layout>
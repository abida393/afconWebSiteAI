<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="{ 
        cities: {{ $cities->toJson() }},
        selectedCity: null,
        showModal: false,
        openCity(city) {
            this.selectedCity = city;
            this.showModal = true;
            document.body.style.overflow = 'hidden';
        },
        closeModal() {
            this.showModal = false;
            this.selectedCity = null;
            document.body.style.overflow = 'auto';
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-slate-900 mb-4">
                    Host <span class="text-[#b8860b]">Cities</span>
                </h1>
                <p class="text-lg text-slate-600">Explore the vibrant venues of AFCON 2025</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <template x-for="city in cities" :key="city.id">
                    <div @click="openCity(city)" class="flex flex-col h-full bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 cursor-pointer hover:-translate-y-1 group">
                        <div class="h-48 bg-slate-200 relative overflow-hidden">
                             <img :src="city.image || '/images/cities/default.jpg'" 
                                  x-on:error="$event.target.src='/images/cities/default.jpg'" 
                                  :alt="city.name" 
                                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                             <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-colors duration-300"></div>
                        </div>
                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="text-xl font-bold text-slate-900 mb-2" x-text="city.name"></h3>
                            <p class="text-slate-600 line-clamp-3" x-text="city.description"></p>
                            <button class="mt-auto px-4 py-2 bg-[#b8860b] text-white rounded-lg hover:bg-[#a0740a] transition-colors w-full">
                                Explore
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Modal -->
        <template x-if="selectedCity">
            <div class="fixed inset-0 z-50 overflow-y-auto" x-show="showModal" style="display: none;">
                <!-- Backdrop -->
                <div class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity" 
                     x-show="showModal"
                     x-transition.opacity
                     @click="closeModal"></div>
    
                <!-- Panel -->
                <div class="relative min-h-screen flex items-center justify-center p-4">
                    <div class="relative w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all"
                         x-show="showModal"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="ease-in duration-200"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95">
                        
                        <!-- Close Button -->
                        <button @click="closeModal" class="absolute top-4 right-4 z-10 p-2 bg-black/20 hover:bg-black/40 text-white rounded-full transition-colors backdrop-blur-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
    
                        <!-- Hero Image -->
                        <div class="h-64 md:h-80 relative">
                            <img :src="selectedCity.image || '/images/cities/default.jpg'" 
                                 x-on:error="$event.target.src='/images/cities/default.jpg'"
                                 :alt="selectedCity.name" 
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                            <h2 class="absolute bottom-6 left-6 md:left-10 text-4xl md:text-5xl font-bold text-white tracking-tight" x-text="selectedCity.name"></h2>
                        </div>
    
                        <!-- Content -->
                        <div class="p-6 md:p-10">
                            <!-- Description -->
                            <div class="prose prose-lg text-slate-600 mb-10 max-w-none">
                                <p x-text="selectedCity.description"></p>
                            </div>
    
                            <div class="grid md:grid-cols-2 gap-10">
                                <!-- Stadiums -->
                                <div>
                                    <h3 class="text-xl font-bold text-slate-900 mb-4 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-[#b8860b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        Stadiums
                                    </h3>
                                    <template x-if="selectedCity.stadiums && selectedCity.stadiums.length > 0">
                                        <ul class="space-y-3">
                                            <template x-for="stadium in selectedCity.stadiums" :key="stadium.id">
                                                <li class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex items-start gap-4">
                                                    <div class="flex-1">
                                                        <div class="font-bold text-slate-800" x-text="stadium.name"></div>
                                                        <div class="text-sm text-slate-500 mt-1" x-text="'Capacity: ' + (stadium.capacity || 'N/A')"></div>
                                                    </div>
                                                </li>
                                            </template>
                                        </ul>
                                    </template>
                                    <template x-if="!selectedCity.stadiums || selectedCity.stadiums.length === 0">
                                        <p class="text-slate-400 italic">No stadiums listed.</p>
                                    </template>
                                </div>
    
                                <!-- Tourist Spots -->
                                <div>
                                    <h3 class="text-xl font-bold text-slate-900 mb-4 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-[#b8860b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        Highlights
                                    </h3>
                                    <template x-if="selectedCity.tourist_spots && selectedCity.tourist_spots.length > 0">
                                        <ul class="space-y-2">
                                            <template x-for="spot in selectedCity.tourist_spots" :key="spot.id">
                                                <li class="flex items-center gap-2 text-slate-700">
                                                    <span class="w-1.5 h-1.5 bg-[#b8860b] rounded-full"></span>
                                                    <span x-text="spot.name"></span>
                                                </li>
                                            </template>
                                        </ul>
                                    </template>
                                    <template x-if="!selectedCity.tourist_spots || selectedCity.tourist_spots.length === 0">
                                        <p class="text-slate-400 italic">No tourist spots listed.</p>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>

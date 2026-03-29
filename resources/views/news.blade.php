<x-app-layout>
    <div x-data="{ selectedNews: null }" class="min-h-screen bg-gradient-to-b from-gray-50 to-white font-sans">
        <!-- Featured Article (Hero - Full Width) -->
        <div class="relative z-20">
            @if($featuredNews)
            <div @click="selectedNews = {{ $featuredNews->toJson() }}" class="relative w-full h-[600px] group cursor-pointer overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent z-10 transition-opacity duration-300 group-hover:from-black/95"></div>
                <img src="/images{{ $featuredNews->image_url }}" alt="{{ $featuredNews->title }}"
                    class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                <div class="absolute bottom-0 left-0 w-full p-8 md:p-16 z-20">
                    <div class="max-w-7xl mx-auto">
                        <span class="bg-[#c1272d] text-white px-4 py-1 rounded-full text-sm font-bold uppercase tracking-wider mb-4 inline-block">
                            {{ $featuredNews->category ?? 'News' }}
                        </span>
                        <h2 class="text-4xl md:text-7xl font-bold text-white mb-6 leading-tight group-hover:text-[#b8860b] transition-colors drop-shadow-lg max-w-4xl">
                            {{ $featuredNews->title }}
                        </h2>
                        <p class="text-gray-200 text-xl md:text-3xl line-clamp-2 mb-8 drop-shadow-md max-w-3xl">
                            {{ $featuredNews->summary }}
                        </p>
                        <span class="text-white/90 font-medium flex items-center gap-2 text-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $featuredNews->published_at ? \Carbon\Carbon::parse($featuredNews->published_at)->diffForHumans() : 'Recently' }}
                        </span>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Main Content Container -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            
            <!-- Category Tabs -->
            <div class="mb-12">
                <div class="flex overflow-x-auto gap-8 border-b border-gray-200 pb-2 scrollbar-thin">
                    <a href="{{ route('news') }}" 
                       class="whitespace-nowrap pb-4 text-lg font-semibold transition-all border-b-2 {{ !request('category') ? 'text-gray-900 border-[#b8860b]' : 'text-gray-500 border-transparent hover:text-gray-900 hover:border-gray-300' }}">
                        All News
                    </a>
                    
                    @foreach($categories as $category)
                    <a href="{{ route('news', ['category' => $category]) }}" 
                       class="whitespace-nowrap pb-4 text-lg font-semibold transition-all border-b-2 {{ request('category') == $category ? 'text-gray-900 border-[#b8860b]' : 'text-gray-500 border-transparent hover:text-gray-900 hover:border-gray-300' }}">
                        {{ $category }}
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- News Grid -->
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3 mb-16">
                @foreach($news as $article)
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col h-full animate-[fadeIn_0.5s_ease-out_forwards] cursor-pointer"
                     style="animation-delay: {{ $loop->index * 100 }}ms"
                     @click="selectedNews = {{ $article->toJson() }}">
                    <div class="relative h-64 overflow-hidden">
                        <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors z-10"></div>
                        <img src="/images{{ $article->image_url }}" alt="{{ $article->title }}"
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <span class="absolute top-4 left-4 z-20 bg-[#b8860b] text-white px-3 py-1 rounded-full text-xs font-bold uppercase">
                            {{ $article->category ?? 'News' }}
                        </span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-[#c1272d] transition-colors leading-tight">
                            {{ $article->title }}
                        </h3>
                        <p class="text-gray-500 text-sm mb-4 line-clamp-3 flex-1">
                            {{ $article->summary }}
                        </p>
                        <div class="flex items-center justify-between text-xs text-gray-400 font-medium mt-auto pt-4 border-t border-gray-100">
                            <span>{{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->diffForHumans() : '' }}</span>
                            <span class="flex items-center gap-1 group-hover:text-[#b8860b] transition-colors">
                                Read More
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Newsletter Section -->
            <div class="bg-gradient-to-r from-[#1a1a1a] to-gray-900 rounded-2xl p-8 md:p-12 mb-16 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-[#b8860b]/10 rounded-full -translate-y-32 translate-x-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-[#c1272d]/10 rounded-full translate-y-24 -translate-x-24"></div>
                
                <div class="relative z-10 max-w-2xl">
                    <h3 class="text-3xl font-bold text-white mb-4">Never Miss a Kick</h3>
                    <p class="text-gray-300 mb-8">
                        Subscribe to our newsletter for daily updates, match previews, and exclusive content from AFCON 2025 in Morocco.
                    </p>
                    
                    <form class="flex flex-col sm:flex-row gap-4">
                        <input type="email" 
                               placeholder="Your email address" 
                               class="flex-1 px-6 py-3 rounded-lg bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#b8860b]">
                        <button type="submit" 
                                class="px-8 py-3 bg-[#b8860b] text-white font-semibold rounded-lg hover:bg-[#a0760a] transition-all transform hover:-translate-y-0.5">
                            Subscribe
                        </button>
                    </form>
                    

                </div>
            </div>

            <!-- Pagination -->
            <div class="flex items-center justify-between border-t border-gray-200 pt-8">
                <button class="flex items-center gap-2 px-6 py-3 text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </button>
                
                <div class="flex items-center gap-2">
                    <button class="w-10 h-10 rounded-lg bg-[#b8860b] text-white font-semibold">1</button>
                    <button class="w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">2</button>
                    <button class="w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">3</button>
                    <span class="text-gray-400">...</span>
                    <button class="w-10 h-10 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">8</button>
                </div>
                
                <button class="flex items-center gap-2 px-6 py-3 text-gray-600 hover:text-gray-900 transition-colors">
                    Next
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

            <!-- News Modal -->
            <template x-if="selectedNews">
                <div class="fixed inset-0 z-50 flex items-center justify-center p-4" 
                     x-transition:enter="transition ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="transition ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0">
                    
                    <!-- Backdrop -->
                    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="selectedNews = null"></div>

                    <!-- Modal Card -->
                    <div class="relative bg-white rounded-3xl overflow-hidden shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto" @click.stop>
                        <!-- Close Button -->
                        <button @click="selectedNews = null" class="absolute top-4 right-4 z-50 p-2 bg-black/50 hover:bg-black/70 text-white rounded-full transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>

                        <!-- Image -->
                        <div class="relative h-64 md:h-96">
                            <img :src="'/images' + selectedNews.image_url" :alt="selectedNews.title" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 p-8">
                                <span class="bg-[#c1272d] text-white px-4 py-1 rounded-full text-sm font-bold uppercase tracking-wider mb-3 inline-block" x-text="selectedNews.category || 'News'"></span>
                                <h2 class="text-2xl md:text-5xl font-bold text-white leading-tight" x-text="selectedNews.title"></h2>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-8 md:p-12">
                            <div class="flex items-center gap-4 text-gray-500 text-sm mb-8 border-b border-gray-100 pb-8">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span x-text="new Date(selectedNews.published_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })"></span>
                                </span>
                            </div>

                            <p class="text-xl text-gray-800 leading-relaxed font-serif whitespace-pre-line" x-text="selectedNews.content || selectedNews.summary"></p>

                            <div class="mt-8 flex justify-end">
                                <button @click="selectedNews = null" class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg transition-colors">
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .scrollbar-thin::-webkit-scrollbar {
            height: 4px;
        }
        .scrollbar-thin::-webkit-scrollbar-track {
            background: transparent;
        }
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background-color: #e5e7eb;
            border-radius: 20px;
        }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background-color: #b8860b;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>
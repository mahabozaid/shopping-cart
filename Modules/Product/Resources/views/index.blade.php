@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-12" x-data="{ 
                                                search: '{{ $searchQuery ?? '' }}',
                                                products: @js($products),
                                                recommendations: [],
                                                loadingRecommendations: true,
                                                init() {
                                                    const url = new URL('{{ route('recommendations.index') }}', window.location.origin);
                                                    if (this.search) url.searchParams.append('q', this.search);

                                                    fetch(url)
                                                        .then(res => res.json())
                                                        .then(data => {
                                                            this.recommendations = data;
                                                            this.loadingRecommendations = false;
                                                        })
                                                        .catch(err => {
                                                            console.error('Failed to load recommendations', err);
                                                            this.loadingRecommendations = false;
                                                        });
                                                },
                                                get filteredProducts() {
                                                    const searchFiltered = !this.search ? this.products : this.products.filter(p => 
                                                        p.name.toLowerCase().includes(this.search.toLowerCase()) || 
                                                        p.description.toLowerCase().includes(this.search.toLowerCase())
                                                    );

                                                    // Exclude products that are already in recommendations
                                                    const recIds = this.recommendations.map(r => r.id);
                                                    return searchFiltered.filter(p => !recIds.includes(p.id));
                                                },
                                                get filteredRecommendations() {
                                                    if (!this.search) return this.recommendations;
                                                    return this.recommendations.filter(p => 
                                                        p.name.toLowerCase().includes(this.search.toLowerCase()) || 
                                                        p.description.toLowerCase().includes(this.search.toLowerCase())
                                                    );
                                                }
                                            }">

        <!-- Hero Section with Search -->
        <div
            class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-blue-700 to-indigo-800 p-12 text-center text-white mb-20 shadow-2xl">
            <h1 class="text-5xl font-extrabold mb-6 tracking-tight leading-tight">Modern Shopping <br /> <span
                    class="text-blue-200">Reimagined</span>.</h1>
            <p class="text-lg text-blue-100/80 mb-10 max-w-2xl mx-auto font-medium">Explore our premium collection of
                hand-picked products, powered by AI recommendation to find exactly what you love.</p>

            <form action="{{ route('home') }}" method="GET" class="max-w-xl mx-auto relative group">
                <div class="absolute inset-y-0 left-0 pl-1 py-1 flex items-center pointer-events-none transition-transform">
                    <svg class="ml-4 w-5 h-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="q" x-model="search" value="{{ $searchQuery ?? '' }}"
                    placeholder="Search for your next favorite thing..."
                    class="w-full bg-white/95 border-0 focus:ring-4 focus:ring-blue-400/30 rounded-2xl py-5 pl-14 pr-6 text-slate-800 placeholder-slate-400 shadow-lg text-lg transition-all focus:scale-[1.02]">
                <div class="absolute inset-y-0 right-4 flex items-center">
                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-blue-700 transition-colors">AI
                        Search</button>
                </div>
            </form>
        </div>

        <!-- Recommendations Section -->
        <section class="mb-24" x-show="loadingRecommendations || filteredRecommendations.length > 0">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
                    <span class="w-2 h-8 bg-blue-600 rounded-full"></span>
                    AI-Powered Products <span
                        class="bg-blue-100 text-blue-700 text-[10px] px-2 py-0.5 rounded-full uppercase tracking-wider font-bold">Recommended</span>
                </h2>
            </div>

            <!-- Loading Skeleton -->
            <div x-show="loadingRecommendations" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <template x-for="i in [1,2,3]" :key="i">
                    <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm animate-pulse">
                        <div class="aspect-square bg-slate-100 rounded-2xl mb-6"></div>
                        <div class="h-6 bg-slate-100 rounded-full w-3/4 mb-4"></div>
                        <div class="h-4 bg-slate-100 rounded-full w-1/2"></div>
                    </div>
                </template>
            </div>

            <!-- Recommendations Grid -->
            <div x-show="!loadingRecommendations" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <template x-for="rec in filteredRecommendations" :key="'rec-'+rec.id">
                    <div
                        class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="aspect-square bg-slate-50 rounded-2xl mb-6 overflow-hidden relative">
                            <img :src="rec.image"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-tr from-blue-50/20 to-indigo-50/10 pointer-events-none">
                            </div>
                        </div>
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="font-bold text-lg text-slate-900 leading-tight group-hover:text-blue-600 transition-colors"
                                x-text="rec.name">
                            </h3>
                            <span class="font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full text-sm"
                                x-text="'$' + parseFloat(rec.price).toFixed(2)"></span>
                        </div>
                        <p class="text-slate-500 text-sm mb-6 line-clamp-2 leading-relaxed" x-text="rec.description">
                        </p>
                        <a :href="'/products/' + rec.id"
                            class="w-full bg-slate-900 text-white text-center py-3.5 rounded-2xl font-bold tracking-wide hover:bg-slate-800 transition-all flex items-center justify-center gap-2 group/btn shadow-md">
                            View Product <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </template>
            </div>
        </section>

        <!-- Main Grid Section -->
        <section>
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
                    <span class="w-2 h-8 bg-slate-200 rounded-full"></span>
                    Fresh Arrivals
                </h2>
                <div class="text-slate-500 text-sm font-medium"><span x-text="filteredProducts.length"></span> items found
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <template x-for="p in filteredProducts" :key="p.id">
                    <div
                        class="bg-white border border-slate-100 rounded-3xl p-5 shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-1">
                        <div class="aspect-[4/3] bg-slate-50 rounded-2xl mb-5 overflow-hidden relative">
                            <img :src="p.image"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-tr from-slate-100/30 to-white/10 pointer-events-none">
                            </div>
                        </div>
                        <h3 class="font-bold text-slate-900 group-hover:text-blue-600 transition-colors truncate mb-1"
                            x-text="p.name"></h3>
                        <p class="text-slate-500 text-xs mb-4 line-clamp-1 font-medium" x-text="p.description"></p>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-50">
                            <span class="font-bold text-slate-900" x-text="'$' + parseFloat(p.price).toFixed(2)"></span>
                            <a :href="'/products/' + p.id"
                                class="p-2.5 bg-slate-100 text-slate-900 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="filteredProducts.length === 0"
                class="py-20 text-center bg-white rounded-3xl border border-dashed border-slate-200 mt-8"
                style="display: none;">
                <div class="mb-4 inline-flex p-4 bg-slate-50 rounded-full text-slate-400">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800">No products found for "<span x-text="search"></span>"</h3>
                <p class="text-slate-500 mt-2">Try a different search term or explore all arrivals.</p>
                <button @click="search = ''" class="mt-6 text-blue-600 font-bold hover:underline">Clear Search</button>
            </div>
        </section>
    </div>
@endsection
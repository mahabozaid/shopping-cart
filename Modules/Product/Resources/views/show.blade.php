@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-12" x-data="{ 
                    quantity: 1,
                    recommendations: [],
                    loading: true,
                    init() {
                    const url = new URL('{{ route('recommendations.index', $product->id) }}', window.location.origin);
                    console.log('Fetching recommendations from:', url.toString());
                    fetch(url)
                        .then(res => res.json())
                        .then(data => {
                            console.log('Recommendations loaded:', data);
                            this.recommendations = data;
                            this.loading = false;
                        })
                        .catch(err => {
                            console.error('Failed to load recommendations', err);
                            this.loading = false;
                        });
                }
            }">
        <div class="flex flex-col lg:flex-row gap-16 items-start mb-24">
            <!-- Product Image -->
            <div class="w-full lg:w-1/2 group">
                <div
                    class="aspect-square bg-slate-50 rounded-[40px] border border-slate-100 overflow-hidden relative transition-all hover:shadow-2xl hover:border-blue-100/50">
                    <img src="{{ $product->image }}"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-tr from-blue-50/10 to-transparent pointer-events-none">
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="w-full lg:w-1/2">
                <nav class="flex mb-8 text-sm font-semibold tracking-wide" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li><a href="{{ route('home') }}" class="text-slate-500 hover:text-blue-600">Home</a></li>
                        <li><svg class="h-4 w-4 text-slate-300" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z">
                                </path>
                            </svg></li>
                        <li class="text-blue-600">Product Details</li>
                    </ol>
                </nav>

                <h1 class="text-5xl font-black text-slate-900 mb-6 leading-tight">{{ $product->name }}</h1>
                <div class="flex items-center gap-4 mb-8">
                    <span
                        class="text-3xl font-extrabold text-blue-600 bg-blue-50 px-6 py-2 rounded-2xl">${{ number_format($product->price, 2) }}</span>
                    <span
                        class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full font-bold uppercase tracking-widest">In
                        Stock</span>
                </div>

                <p class="text-slate-600 text-lg leading-relaxed mb-10 pb-10 border-b border-slate-100">
                    {{ $product->description }}
                </p>

                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="space-y-8">
                    @csrf
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <div
                            class="flex items-center bg-slate-100/80 rounded-2xl p-2 border border-slate-200/50 shadow-inner">
                            <button type="button" @click="if(quantity > 1) quantity--"
                                class="w-12 h-12 flex items-center justify-center rounded-xl bg-white text-slate-600 hover:text-blue-600 hover:shadow-sm transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4">
                                    </path>
                                </svg>
                            </button>
                            <input type="number" name="quantity" x-model="quantity"
                                class="w-16 bg-transparent border-0 text-center font-black text-slate-900 focus:ring-0 text-lg">
                            <button type="button" @click="quantity++"
                                class="w-12 h-12 flex items-center justify-center rounded-xl bg-white text-slate-600 hover:text-blue-600 hover:shadow-sm transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                        </div>
                        <button type="submit"
                            class="w-full sm:flex-1 bg-slate-900 text-white py-5 rounded-2xl font-black tracking-widest hover:bg-slate-800 transition-all flex items-center justify-center gap-3 shadow-lg hover:shadow-2xl hover:-translate-y-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            ADD TO BAG
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recommendations Section -->
        <section class="mt-32" x-show="loading || recommendations.length > 0">
            <div class="flex items-baseline justify-between mb-12 border-b border-slate-100 pb-8">
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">You might also <span
                        class="text-blue-600">like</span>.</h2>
                <p class="text-slate-500 font-medium">Specially curated for your taste</p>
            </div>

            <!-- Loading Skeleton -->
            <div x-show="loading" class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <template x-for="i in [1,2,3]" :key="i">
                    <div class="animate-pulse">
                        <div class="aspect-square bg-slate-100 rounded-[32px] mb-6"></div>
                        <div class="h-6 bg-slate-100 rounded-full w-3/4 mb-3"></div>
                        <div class="h-4 bg-slate-100 rounded-full w-1/4"></div>
                    </div>
                </template>
            </div>

            <!-- Recommendations Grid -->
            <div x-show="!loading" class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <template x-for="rec in recommendations" :key="rec.id">
                    <div class="group">
                        <a :href="'/products/' + rec.id"
                            class="block mb-6 overflow-hidden rounded-[32px] bg-slate-50 aspect-square relative border border-slate-100 hover:border-blue-100/50 transition-all shadow-sm hover:shadow-2xl">
                            <img :src="rec.image"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-tr from-blue-50/20 to-transparent">
                            </div>
                        </a>
                        <h3 class="font-bold text-xl text-slate-900 mb-2 group-hover:text-blue-600 transition-colors"
                            x-text="rec.name"></h3>
                        <div class="flex items-center justify-between">
                            <span class="font-black text-slate-900" x-text="'$' + parseFloat(rec.price).toFixed(2)"></span>
                            <span
                                class="text-slate-400 text-sm font-bold uppercase tracking-widest group-hover:text-blue-500 transition-colors">Details
                                &rarr;</span>
                        </div>
                    </div>
                </template>
            </div>
        </section>
    </div>
@endsection
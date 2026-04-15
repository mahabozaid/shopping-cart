@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-16" x-data="{
                    cart: @js($cart),
                    total: @js($total),
                    updateQuantity(productId, quantity) {
                        if(quantity < 1) return;
                        fetch(`/cart/update/${productId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ quantity })
                        }).then(() => {
                            // Recalculate local total for snappy UI
                            let item = this.cart.find(i => i.productId === productId);
                            if(item) {
                                item.quantity = parseInt(quantity);
                                this.total = this.cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
                            }
                        });
                    }
                }">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-12 tracking-tight">Shopping <span
                class="text-blue-600">Bag</span>.</h1>

        @if($cart->isEmpty())
            <div class="bg-white border border-slate-100 rounded-[40px] p-24 text-center shadow-xl">
                <div class="mb-8 inline-flex p-8 bg-blue-50 text-blue-300 rounded-full border border-blue-100">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-slate-800 mb-4">Your bag is empty</h2>
                <p class="text-slate-500 mb-10 max-w-sm mx-auto font-medium leading-relaxed">Looks like you haven't added
                    anything to your bag yet. Let's find something amazing for you!</p>
                <a href="{{ route('home') }}"
                    class="inline-flex bg-slate-900 text-white px-10 py-4.5 rounded-2xl font-black tracking-widest hover:bg-slate-800 transition-all shadow-lg hover:shadow-2xl">BROWSE
                    PRODUCTS</a>
            </div>
        @else
            <div class="flex flex-col xl:flex-row gap-16 items-start">
                <!-- Items Table -->
                <div class="w-full xl:w-2/3 space-y-6">
                    <template x-for="item in cart" :key="item.productId">
                        <div
                            class="bg-white border border-slate-100 rounded-[32px] p-8 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col md:flex-row items-center gap-10">
                            <div class="w-32 h-32 bg-slate-50 rounded-3xl overflow-hidden relative shadow-inner group">
                                <img :src="item.image"
                                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-tr from-blue-50/10 to-transparent"></div>
                            </div>

                            <div class="flex-grow text-center md:text-left">
                                <h3 class="text-xl font-black text-slate-900 mb-2" x-text="item.name"></h3>
                                <p class="text-blue-600 font-bold mb-4" x-text="'$' + parseFloat(item.price).toFixed(2)"></p>
                            </div>

                            <div class="flex items-center gap-6">
                                <div class="flex items-center bg-slate-50 rounded-2xl p-1.5 border border-slate-200/50">
                                    <button @click="updateQuantity(item.productId, item.quantity - 1)"
                                        class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-slate-600 hover:text-blue-600 shadow-sm transition-all">&minus;</button>
                                    <input type="number" x-model="item.quantity"
                                        @change="updateQuantity(item.productId, $event.target.value)"
                                        class="w-12 bg-transparent border-0 text-center font-black text-slate-900 focus:ring-0">
                                    <button @click="updateQuantity(item.productId, item.quantity + 1)"
                                        class="w-10 h-10 flex items-center justify-center rounded-xl bg-white text-slate-600 hover:text-blue-600 shadow-sm transition-all">&plus;</button>
                                </div>

                                <div class="w-24 text-right">
                                    <p class="font-black text-slate-900" x-text="'$' + (item.price * item.quantity).toFixed(2)">
                                    </p>
                                </div>

                                <form :action="'/cart/remove/' + item.productId" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-3 text-slate-300 hover:text-red-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Summary Card -->
                <div class="w-full xl:w-1/3">
                    <div class="bg-white border border-slate-100 rounded-[40px] p-10 shadow-2xl sticky top-24">
                        <h2 class="text-2xl font-black text-slate-900 mb-8 border-b border-slate-100 pb-6">Summary</h2>

                        <div class="space-y-6 mb-10">
                            <div class="flex justify-between font-bold text-slate-500">
                                <span>Subtotal</span>
                                <span class="text-slate-900" x-text="'$' + total.toFixed(2)"></span>
                            </div>
                            <div class="flex justify-between font-bold text-slate-500">
                                <span>Shipping</span>
                                <span class="text-slate-900">FREE</span>
                            </div>
                            <div class="flex justify-between items-center py-6 border-t border-slate-200 mt-6">
                                <span class="text-xl font-black text-slate-900">Total</span>
                                <span class="text-3xl font-black text-blue-600" x-text="'$' + total.toFixed(2)"></span>
                            </div>
                        </div>

                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <input type="hidden" name="idempotency_key" value="{{ \Illuminate\Support\Str::uuid() }}">
                            <button type="submit"
                                class="w-full bg-slate-900 text-white py-6 rounded-3xl font-black tracking-widest hover:bg-slate-800 transition-all flex items-center justify-center gap-3 shadow-xl hover:shadow-2xl hover:-translate-y-1">
                                CHECKOUT NOW &rarr;
                            </button>
                        </form>

                        <div class="mt-8 flex items-center justify-center gap-6 opacity-40 grayscale pointer-events-none">
                            <span class="w-10 h-6 bg-slate-200 rounded"></span>
                            <span class="w-10 h-6 bg-slate-200 rounded"></span>
                            <span class="w-10 h-6 bg-slate-200 rounded"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-24 flex items-center justify-center">
        <div class="w-full max-w-lg">
            <div class="bg-white border border-slate-100 rounded-[48px] p-16 shadow-2xl relative overflow-hidden group">
                <div
                    class="absolute inset-0 bg-gradient-to-tr from-blue-50/20 to-indigo-50/10 pointer-events-none group-hover:scale-105 transition-transform duration-700">
                </div>

                <div class="relative z-10 text-center mb-12">
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight leading-tight mb-4 lowercase">Join <br />
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">the
                            community.</span></h1>
                    <p class="text-slate-500 font-medium">Create your account to start shopping</p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="relative z-10 space-y-8">
                    @csrf
                    <div class="space-y-6">
                        <div class="relative group/input">
                            <label class="block text-slate-800 font-bold mb-3 tracking-wide ml-2">Full Name</label>
                            <div class="relative">
                                <span
                                    class="absolute inset-y-0 left-0 pl-6 flex items-center text-slate-500 group-focus-within/input:text-blue-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </span>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                    class="w-full bg-slate-50 border border-slate-200/50 focus:ring-4 focus:ring-blue-400/20 rounded-3xl py-5 pl-16 pr-6 text-slate-900 font-medium transition-all shadow-inner placeholder-slate-400">
                            </div>
                            @error('name') <p class="text-red-500 text-sm mt-3 font-bold ml-2">{{ $message }}</p> @enderror
                        </div>

                        <div class="relative group/input">
                            <label class="block text-slate-800 font-bold mb-3 tracking-wide ml-2">Email Address</label>
                            <div class="relative">
                                <span
                                    class="absolute inset-y-0 left-0 pl-6 flex items-center text-slate-500 group-focus-within/input:text-blue-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="w-full bg-slate-50 border border-slate-200/50 focus:ring-4 focus:ring-blue-400/20 rounded-3xl py-5 pl-16 pr-6 text-slate-900 font-medium transition-all shadow-inner placeholder-slate-400">
                            </div>
                            @error('email') <p class="text-red-500 text-sm mt-3 font-bold ml-2">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="relative group/input">
                                <label class="block text-slate-800 font-bold mb-3 tracking-wide ml-2">Password</label>
                                <input type="password" name="password" required
                                    class="w-full bg-slate-50 border border-slate-200/50 focus:ring-4 focus:ring-blue-400/20 rounded-3xl py-5 px-6 text-slate-900 font-medium transition-all shadow-inner placeholder-slate-400">
                                @error('password') <p class="text-red-500 text-sm mt-3 font-bold ml-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="relative group/input">
                                <label class="block text-slate-800 font-bold mb-3 tracking-wide ml-2">Confirm</label>
                                <input type="password" name="password_confirmation" required
                                    class="w-full bg-slate-50 border border-slate-200/50 focus:ring-4 focus:ring-blue-400/20 rounded-3xl py-5 px-6 text-slate-900 font-medium transition-all shadow-inner placeholder-slate-400">
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-slate-900 text-white py-6 rounded-3xl font-black tracking-widest hover:bg-slate-800 transition-all flex items-center justify-center gap-3 shadow-xl hover:shadow-2xl hover:-translate-y-1">
                        CREATE ACCOUNT &rarr;
                    </button>
                </form>

                <div class="mt-12 text-center relative z-10 py-6 border-t border-slate-100 flex flex-col gap-3">
                    <p class="text-slate-500 font-bold uppercase tracking-widest text-[10px]">Already have an account?</p>
                    <a href="{{ route('login') }}"
                        class="text-blue-600 font-black text-lg hover:underline transition-all">LOG IN INSTEAD</a>
                </div>
            </div>
        </div>
    </div>
@endsection
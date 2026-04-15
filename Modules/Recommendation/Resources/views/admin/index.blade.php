@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Recent <span
                    class="text-blue-600">Recommendations</span>.</h1>
            <p class="text-slate-500 mt-2 font-medium">Monitoring AI behavior and suggestions in real-time.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white border border-slate-100 p-8 rounded-[32px] shadow-sm">
                <p class="text-slate-400 text-sm font-black uppercase tracking-widest mb-2">Total Requests</p>
                <h3 class="text-4xl font-black text-slate-900">{{ $stats['total_requests'] }}</h3>
            </div>
            <div class="bg-white border border-slate-100 p-8 rounded-[32px] shadow-sm">
                <p class="text-slate-400 text-sm font-black uppercase tracking-widest mb-2">Semantic Searches</p>
                <h3 class="text-4xl font-black text-blue-600">{{ $stats['semantic_search'] }}</h3>
            </div>
            <div class="bg-white border border-slate-100 p-8 rounded-[32px] shadow-sm">
                <p class="text-slate-400 text-sm font-black uppercase tracking-widest mb-2">Contextual AI</p>
                <h3 class="text-4xl font-black text-indigo-600">{{ $stats['semantic_context'] }}</h3>
            </div>
        </div>

        <!-- Logs Table -->
        <div class="bg-white border border-slate-100 rounded-[40px] shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-8 py-6 text-sm font-black uppercase tracking-widest text-slate-400">Context</th>
                            <th class="px-8 py-6 text-sm font-black uppercase tracking-widest text-slate-400">Algorithm</th>
                            <th class="px-8 py-6 text-sm font-black uppercase tracking-widest text-slate-400">Suggested
                                Products</th>
                            <th class="px-8 py-6 text-sm font-black uppercase tracking-widest text-slate-400">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($logs as $log)
                            <tr class="hover:bg-blue-50/30 transition-colors">
                                <td class="px-8 py-8">
                                    @if($log->search_query)
                                        <div class="flex items-center gap-3">
                                            <span class="p-2 bg-blue-100 text-blue-600 rounded-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                                </svg>
                                            </span>
                                            <span class="font-bold text-slate-900">Query: {{ $log->search_query }}</span>
                                        </div>
                                    @elseif($log->product)
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $log->product->image }}" class="w-10 h-10 rounded-xl object-cover">
                                            <span class="font-bold text-slate-900">{{ $log->product->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic">No context</span>
                                    @endif
                                </td>
                                <td class="px-8 py-8">
                                    <span
                                        class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest 
                                            {{ $log->algorithm === 'semantic_search' ? 'bg-blue-100 text-blue-700' : 'bg-indigo-100 text-indigo-700' }}">
                                        {{ str_replace('_', ' ', $log->algorithm) }}
                                    </span>
                                </td>
                                <td class="px-8 py-8">
                                    <div class="flex -space-x-3">
                                        @php
                                            $suggestedProducts = \Modules\Product\Models\Product::whereIn('id', $log->suggested_product_ids)->get();
                                        @endphp
                                        @foreach($suggestedProducts as $suggested)
                                            <img src="{{ $suggested->image }}" title="{{ $suggested->name }}"
                                                class="w-10 h-10 rounded-xl object-cover border-4 border-white shadow-sm hover:translate-y-[-4px] transition-transform">
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-8 py-8">
                                    <span
                                        class="text-slate-500 font-medium text-sm">{{ $log->created_at->diffForHumans() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-16 text-center text-slate-400 font-medium">No recommendation logs
                                    found yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8">
            {{ $logs->links() }}
        </div>
    </div>
@endsection
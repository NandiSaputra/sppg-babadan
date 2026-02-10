<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-black text-2xl text-slate-800 tracking-tight">
                {{ __('Dashboard Admin') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <!-- Stats Grid -->
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                @foreach($category_stats as $index => $category)
                    @php
                        $colors = [
                            ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100', 'icon' => 'bg-emerald-100/50'],
                            ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'border' => 'border-blue-100', 'icon' => 'bg-blue-100/50'],
                            ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-indigo-100', 'icon' => 'bg-indigo-100/50'],
                            ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'border' => 'border-purple-100', 'icon' => 'bg-purple-100/50'],
                        ];
                        $c = $colors[$index % count($colors)];
                    @endphp
                    <div class="bg-white overflow-hidden rounded-4xl border border-slate-100 shadow-sm p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="flex flex-col gap-4">
                            <div class="p-3 rounded-2xl {{ $c['icon'] }} {{ $c['text'] }} w-fit">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black {{ $c['text'] }} uppercase tracking-widest mb-1">{{ $category->name }}</p>
                                <p class="text-3xl font-black text-slate-800 tracking-tight">{{ number_format($category->total_realisasi ?? 0) }}</p>
                                <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-tighter">{{ number_format($category->recipients_count ?? 0) }} Sekolah / Lembaga</p>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Testimoni Pending -->
                <div class="bg-white overflow-hidden rounded-4xl border border-slate-100 shadow-sm p-8 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="flex flex-col gap-4">
                        <div class="p-3 rounded-2xl bg-rose-50 text-rose-600 w-fit">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-rose-600 uppercase tracking-widest mb-1">Testimoni Pending</p>
                            <p class="text-3xl font-black text-slate-800 tracking-tight">{{ $stats['testimoni_pending'] }}</p>
                            <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-tighter">Perlu Moderasi</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category Breakdown -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                <div class="bg-white overflow-hidden rounded-4xl border border-slate-100 shadow-sm p-8">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                        <span class="w-8 h-[2px] bg-slate-100"></span>
                        Rincian Per Kategori
                    </h3>
                    <div class="space-y-6">
                        @foreach($category_stats as $cat)
                            <div class="flex justify-between items-center group">
                                <div>
                                    <span class="text-sm font-black text-slate-700 block">{{ $cat->name }}</span>
                                    <span class="text-[10px] text-slate-400 uppercase font-bold tracking-tight">{{ number_format($cat->total_realisasi ?? 0) }} jiwa penerima manfaat</span>
                                </div>
                                <div class="px-3 py-1 bg-slate-50 rounded-full text-[11px] font-black text-slate-600 border border-slate-100">
                                    {{ $cat->recipients_count ?? 0 }} SEKOLAH
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white overflow-hidden rounded-4xl border border-slate-100 shadow-sm p-8 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                            <span class="w-8 h-[2px] bg-slate-100"></span>
                            Informasi Cepat
                        </h3>
                        <div class="p-6 bg-emerald-50 rounded-3xl border border-emerald-100 mb-6">
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Total Layanan</p>
                            <p class="text-3xl font-black text-emerald-700 tracking-tight">{{ number_format($stats['total_realisasi']) }} <span class="text-sm uppercase opacity-60">Jiwa</span></p>
                        </div>
                    </div>
                    <p class="text-xs font-medium text-slate-400 leading-relaxed italic">
                        Data ini mencakup seluruh cakupan wilayah operasional SPPG Babadan berdasarkan entri data terbaru untuk berbagai kelompok sasaran (Siswa, Guru, Staff, dan lainnya).
                    </p>
                </div>
            </div>

            <!-- Management Links -->
            <div class="bg-white overflow-hidden rounded-4xl border border-slate-100 shadow-sm p-8">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-8 flex items-center gap-2">
                    <span class="w-8 h-[2px] bg-slate-100"></span>
                    Manajemen Cepat
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <a href="{{ route('admin.recipients.index') }}" class="group p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:bg-slate-900 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center gap-3">
                            <div class="p-3 bg-white rounded-2xl text-slate-400 group-hover:text-slate-900 transition-colors shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest group-hover:text-white transition-colors">Data Penerima</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.recipient-categories.index') }}" class="group p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:bg-slate-900 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center gap-3">
                            <div class="p-3 bg-white rounded-2xl text-slate-400 group-hover:text-slate-900 transition-colors shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest group-hover:text-white transition-colors">Kategori</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.menus.index') }}" class="group p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:bg-slate-900 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center gap-3">
                            <div class="p-3 bg-white rounded-2xl text-slate-400 group-hover:text-slate-900 transition-colors shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest group-hover:text-white transition-colors">Menu Gizi</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.posts.index') }}" class="group p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:bg-slate-900 transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                        <div class="flex flex-col items-center text-center gap-3">
                            <div class="p-3 bg-white rounded-2xl text-slate-400 group-hover:text-slate-900 transition-colors shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            </div>
                            <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest group-hover:text-white transition-colors">Berita</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

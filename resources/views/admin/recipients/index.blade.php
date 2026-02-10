<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-black text-2xl text-slate-800 tracking-tight">
                {{ __('Data Penerima') }}
            </h2>
            <div class="flex items-center gap-3">
                <form action="{{ route('admin.recipients.index') }}" method="GET" class="flex items-center gap-2">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari sekolah..." 
                            class="pl-9 pr-4 py-2 border-slate-200 rounded-xl text-sm focus:ring-green-500 focus:border-green-500 w-64 transition-all">
                        <div class="absolute left-3 top-2.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>
                    <select name="category" onchange="this.form.submit()" class="py-2 border-slate-200 rounded-xl text-sm focus:ring-green-500 focus:border-green-500 pr-10">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('admin.recipients.create') }}" class="inline-flex items-center px-5 py-2.5 bg-slate-900 border border-transparent rounded-xl font-black text-[10px] text-white uppercase tracking-[0.2em] hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                    Tambah Data
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl text-emerald-700 flex items-center gap-3 animate-fade-in">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-4xl border border-slate-100">
                <div class="p-0 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 table-fixed">
                            <thead class="bg-slate-50/50">
                                <tr>
                                    <th class="w-1/2 px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Sekolah / Lembaga</th>
                                    <th class="px-6 py-4 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Sasaran</th>
                                    <th class="w-24 px-6 py-4 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi</th>
                                </tr>
                             </thead>
                            <tbody class="bg-white divide-y divide-slate-50">
                                @forelse($recipients as $recipient)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-black text-slate-800">{{ $recipient->nama_penerima }}</div>
                                            <div class="text-[9px] uppercase font-bold text-slate-400 tracking-tighter mt-0.5">
                                                {{ $recipient->category->name ?? 'Lain-lain' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="inline-flex items-center px-3 py-1 bg-slate-100 rounded-full text-[11px] font-bold text-slate-600">
                                                <span>{{ number_format($recipient->total_individu) }}</span>
                                                <span class="ml-1 uppercase text-[9px] opacity-70">Jiwa</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end items-center gap-2">
                                                <a href="{{ route('admin.recipients.edit', $recipient) }}" class="p-2 text-blue-500 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </a>
                                                <form action="{{ route('admin.recipients.destroy', $recipient) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="p-3 bg-slate-50 rounded-full mb-3">
                                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                                </div>
                                                <p class="text-slate-400 font-bold text-sm tracking-tight uppercase">Belum ada data penerima.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($recipients->isNotEmpty())
                             <tfoot class="bg-slate-50/80 border-t-2 border-slate-200">
                                <tr>
                                    <td class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Total Keseluruhan</td>
                                    <td class="px-6 py-5 text-center">
                                        <div class="inline-flex items-center px-4 py-2 bg-white border border-slate-100 rounded-full text-sm font-black text-slate-900 shadow-sm">
                                            <span>{{ number_format($total_sasaran) }}</span>
                                            <span class="ml-1.5 uppercase text-[10px] text-slate-400 tracking-wider">Jiwa</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5"></td>
                                </tr>
                             </tfoot>
                            @endif
                        </table>
                    </div>
                    @if($recipients->hasPages())
                        <div class="p-6 border-t border-slate-100">
                            {{ $recipients->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-black text-2xl text-slate-800 tracking-tight">
                {{ __('Galeri Kegiatan') }}
            </h2>
            <div class="flex items-center gap-4">
                <div class="inline-flex items-center px-4 py-2 bg-slate-100 border border-slate-200 rounded-full text-[11px] font-black text-slate-600 uppercase tracking-widest">
                    <span>{{ $galleries->count() }}</span>
                    <span class="mx-1">/</span>
                    <span>9 FOTO</span>
                </div>
                @if($galleries->count() < 9)
                    <a href="{{ route('admin.galleries.create') }}" class="inline-flex items-center px-5 py-2.5 bg-slate-900 border border-transparent rounded-xl font-black text-[10px] text-white uppercase tracking-[0.2em] hover:bg-slate-800 transition shadow-lg shadow-slate-200 text-nowrap">
                        Tambah Foto
                    </a>
                @else
                    <button disabled class="inline-flex items-center px-5 py-2.5 bg-slate-200 border border-transparent rounded-xl font-black text-[10px] text-slate-400 uppercase tracking-[0.2em] cursor-not-allowed text-nowrap">
                        Limit Tercapai
                    </button>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl text-emerald-700 flex items-center gap-3 animate-fade-in shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($galleries as $gallery)
                    <div class="bg-white overflow-hidden rounded-4xl border border-slate-100 shadow-sm group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="relative aspect-video overflow-hidden">
                            <img src="{{ asset('storage/' . $gallery->foto) }}" alt="{{ $gallery->judul }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                                <p class="text-[10px] font-black text-white uppercase tracking-widest drop-shadow-md">Terbit pada: {{ $gallery->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-sm font-black text-slate-800 tracking-tight line-clamp-1 mb-4">{{ $gallery->judul }}</h3>
                            <div class="flex justify-between items-center pt-4 border-t border-slate-50">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="flex items-center gap-1.5 text-[10px] font-black uppercase tracking-widest text-blue-600 hover:text-blue-700 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit
                                </a>
                                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex items-center gap-1.5 text-[10px] font-black uppercase tracking-widest text-rose-600 hover:text-rose-700 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 text-center">
                        <div class="p-4 bg-slate-50 inline-flex rounded-full mb-4">
                            <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <p class="text-slate-400 font-bold text-sm tracking-tight uppercase">Belum ada foto di galeri kegiatan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

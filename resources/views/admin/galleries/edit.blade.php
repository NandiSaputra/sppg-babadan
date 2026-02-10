<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800 tracking-tight">
            {{ __('Edit Foto Galeri') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-4xl border border-slate-100">
                <div class="p-8 md:p-12 text-gray-900">
                    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-10">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">Pratinjau Foto Saat Ini</label>
                            <div class="relative group w-64 h-64 rounded-3xl overflow-hidden border-4 border-slate-50 shadow-md">
                                <img src="{{ str_starts_with($gallery->foto, 'http') ? $gallery->foto : asset('storage/' . $gallery->foto) }}" 
                                    alt="{{ $gallery->judul }}" 
                                    class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-[10px] font-black text-white uppercase tracking-widest">Foto Aktif</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label for="judul" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Judul Kegiatan</label>
                            <input type="text" name="judul" id="judul" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3.5 px-4 font-bold text-slate-800 transition-all" required value="{{ old('judul', $gallery->judul) }}">
                            @error('judul') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-8">
                            <label for="foto" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Ganti Foto (Opsional)</label>
                            <div class="mt-1 flex justify-center px-6 pt-8 pb-8 border-2 border-slate-200 border-dashed rounded-3xl hover:border-slate-400 transition-colors bg-slate-50/50">
                                <div class="space-y-1 text-center">
                                    <div class="flex text-sm text-slate-600">
                                        <label for="foto" class="relative cursor-pointer bg-white rounded-md font-black text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                            <span>Pilih foto baru</span>
                                            <input id="foto" name="foto" type="file" class="sr-only">
                                        </label>
                                    </div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">Biarkan kosong jika tetap</p>
                                </div>
                            </div>
                            @error('foto') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-end mt-12 pt-10 border-t border-slate-100">
                            <a href="{{ route('admin.galleries.index') }}" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 mr-8 transition">Batal</a>
                            <button type="submit" class="inline-flex items-center px-10 py-4 bg-slate-900 border border-transparent rounded-2xl font-black text-[10px] text-white uppercase tracking-[0.2em] hover:bg-slate-800 transition shadow-xl shadow-slate-200">
                                {{ __('Simpan Perubahan') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800 tracking-tight">
            {{ __('Edit Menu Gizi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-4xl border border-slate-100">
                <div class="p-8 md:p-12 text-gray-900">
                    <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div>
                                <div class="mb-6">
                                    <label for="nama_menu" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Nama Menu</label>
                                    <input type="text" name="nama_menu" id="nama_menu" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3.5 px-4 font-bold text-slate-800 transition-all" required value="{{ old('nama_menu', $menu->nama_menu) }}">
                                    @error('nama_menu') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                                </div>

                                <div class="mb-6">
                                    <label for="kategori" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Kategori Sasaran</label>
                                    <select name="kategori" id="kategori" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3.5 px-4 font-bold text-slate-800 transition-all" required>
                                        <option value="TK / PAUD" {{ old('kategori', $menu->kategori) == 'TK / PAUD' ? 'selected' : '' }}>TK / PAUD</option>
                                        <option value="SD / MI" {{ old('kategori', $menu->kategori) == 'SD / MI' ? 'selected' : '' }}>SD / MI</option>
                                        <option value="SMP / MTs" {{ old('kategori', $menu->kategori) == 'SMP / MTs' ? 'selected' : '' }}>SMP / MTs</option>
                                        <option value="SMA / SMK / MA" {{ old('kategori', $menu->kategori) == 'SMA / SMK / MA' ? 'selected' : '' }}>SMA / SMK / MA</option>
                                        <option value="Ibu Hamil" {{ old('kategori', $menu->kategori) == 'Ibu Hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                                        <option value="Balita" {{ old('kategori', $menu->kategori) == 'Balita' ? 'selected' : '' }}>Balita</option>
                                    </select>
                                    @error('kategori') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                                </div>

                                <div class="mb-6">
                                    <label for="bahan" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Bahan Utama</label>
                                    <textarea name="bahan" id="bahan" rows="3" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3.5 px-4 font-bold text-slate-800">{{ old('bahan', $menu->bahan) }}</textarea>
                                    @error('bahan') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                                </div>

                                <div class="mb-6">
                                    <label for="tanggal_menu" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Tanggal Penayangan</label>
                                    <input type="date" name="tanggal_menu" id="tanggal_menu" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3.5 px-4 font-bold text-slate-800" value="{{ old('tanggal_menu', $menu->tanggal_menu?->format('Y-m-d')) }}">
                                    @error('tanggal_menu') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                                </div>

                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label for="kalori" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Kalori</label>
                                        <input type="number" name="kalori" id="kalori" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3 px-4 font-bold text-slate-800" value="{{ old('kalori', $menu->kalori) }}">
                                    </div>
                                    <div>
                                        <label for="protein" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Protein</label>
                                        <input type="number" name="protein" id="protein" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3 px-4 font-bold text-slate-800" value="{{ old('protein', $menu->protein) }}">
                                    </div>
                                    <div>
                                        <label for="vitamin" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Vitamin</label>
                                        <input type="number" name="vitamin" id="vitamin" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3 px-4 font-bold text-slate-800" value="{{ old('vitamin', $menu->vitamin) }}">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="mb-6">
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">Foto Menu Saat Ini</label>
                                    @if($menu->foto)
                                        <div class="relative group w-48 h-48 rounded-3xl overflow-hidden border-4 border-slate-50 shadow-md mb-6">
                                            <img src="{{ asset('storage/' . $menu->foto) }}" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                <span class="text-[10px] font-black text-white uppercase tracking-widest">Foto Aktif</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="w-48 h-48 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200 flex items-center justify-center mb-6">
                                            <span class="text-[10px] font-black text-slate-300 uppercase">Belum ada foto</span>
                                        </div>
                                    @endif

                                    <label for="foto" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Ganti Foto</label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-3xl hover:border-slate-400 transition-colors bg-slate-50/50">
                                        <div class="space-y-2 text-center">
                                            <svg class="mx-auto h-12 w-12 text-slate-300" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                            <div class="flex text-sm text-slate-600">
                                                <label for="foto" class="relative cursor-pointer bg-white rounded-md font-black text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                                    <span>Unggah foto baru</span>
                                                    <input id="foto" name="foto" type="file" class="sr-only">
                                                </label>
                                            </div>
                                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">Maks. 2MB (JPG, PNG)</p>
                                        </div>
                                    </div>
                                    @error('foto') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-12 pt-10 border-t border-slate-100">
                            <a href="{{ route('admin.menus.index') }}" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 mr-8 transition">Batal</a>
                            <button type="submit" class="inline-flex items-center px-8 py-4 bg-slate-900 border border-transparent rounded-2xl font-black text-[10px] text-white uppercase tracking-[0.2em] hover:bg-slate-800 transition shadow-xl shadow-slate-200">
                                {{ __('Perbarui Menu Gizi') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

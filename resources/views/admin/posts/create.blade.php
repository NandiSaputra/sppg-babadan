<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800 tracking-tight">
            {{ __('Buat Berita Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-4xl border border-slate-100">
                <div class="p-8 md:p-12 text-gray-900">
                    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-8">
                            <label for="judul" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Judul Berita</label>
                            <input type="text" name="judul" id="judul" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-4 px-6 font-black text-xl text-slate-800 transition-all" required value="{{ old('judul') }}" placeholder="Ketikkan judul berita di sini...">
                            @error('judul') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-8">
                            <label for="isi" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Isi Berita</label>
                            <textarea name="isi" id="isi" rows="12" class="mt-1 block w-full rounded-3xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-4 px-6 font-medium text-slate-700 leading-relaxed transition-all" required placeholder="Tuliskan isi berita secara lengkap...">{{ old('isi') }}</textarea>
                            @error('isi') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-8">
                            <label for="gambar" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Gambar Cover</label>
                            <div class="mt-1 flex justify-center px-6 pt-10 pb-10 border-2 border-slate-200 border-dashed rounded-3xl hover:border-slate-400 transition-colors bg-slate-50/50">
                                <div class="space-y-2 text-center">
                                    <svg class="mx-auto h-12 w-12 text-slate-300" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                    <div class="flex text-sm text-slate-600">
                                        <label for="gambar" class="relative cursor-pointer bg-white rounded-md font-black text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                            <span>Unggah gambar cover</span>
                                            <input id="gambar" name="gambar" type="file" class="sr-only">
                                        </label>
                                    </div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">PNG, JPG up to 2MB</p>
                                </div>
                            </div>
                            @error('gambar') <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-end mt-12 pt-10 border-t border-slate-100">
                            <a href="{{ route('admin.posts.index') }}" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 mr-8 transition">Batal</a>
                            <button type="submit" class="inline-flex items-center px-10 py-4 bg-slate-900 border border-transparent rounded-2xl font-black text-[10px] text-white uppercase tracking-[0.2em] hover:bg-slate-800 transition shadow-xl shadow-slate-200">
                                {{ __('Terbitkan Berita Sekarang') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

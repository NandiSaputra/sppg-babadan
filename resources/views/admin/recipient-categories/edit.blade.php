<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800 tracking-tight">
            {{ __('Edit Kategori Penerima') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-4xl border border-slate-100">
                <div class="p-8 md:p-12 text-gray-900">
                    <form action="{{ route('admin.recipient-categories.update', $recipientCategory) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-8">
                            <label for="name" class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Nama Kategori</label>
                            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-slate-900 focus:ring-slate-900 py-3.5 px-4 font-bold text-slate-800 transition-all" required value="{{ old('name', $recipientCategory->name) }}">
                            @error('name')
                                <p class="mt-2 text-[10px] text-rose-500 font-black uppercase tracking-widest">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-12 pt-10 border-t border-slate-100">
                            <a href="{{ route('admin.recipient-categories.index') }}" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 mr-8 transition">Batal</a>
                            <button type="submit" class="inline-flex items-center px-8 py-4 bg-slate-900 border border-transparent rounded-2xl font-black text-[10px] text-white uppercase tracking-[0.2em] hover:bg-slate-800 transition shadow-xl shadow-slate-200">
                                {{ __('Perbarui Kategori') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

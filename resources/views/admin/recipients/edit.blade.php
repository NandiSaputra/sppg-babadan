<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800 tracking-tight">
            {{ __('Edit Penerima Manfaat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-4xl border border-slate-100">
                <div class="p-8 md:p-12 text-gray-900">
                    <form action="{{ route('admin.recipients.update', $recipient) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-10 pb-10 border-b border-slate-100">
                            <h3 class="text-sm font-black uppercase tracking-widest text-slate-400 mb-6">Informasi Dasar</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="nama_penerima" class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Nama Penerima</label>
                                    <input type="text" name="nama_penerima" id="nama_penerima" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 font-bold text-slate-800" required value="{{ old('nama_penerima', $recipient->nama_penerima) }}">
                                    @error('nama_penerima')
                                        <p class="mt-1 text-xs text-red-600 font-bold uppercase">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="recipient_category_id" class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Kategori Penerima</label>
                                    <select name="recipient_category_id" id="recipient_category_id" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 font-bold text-slate-800" required>
                                        <option value="">Pilih Kategori</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('recipient_category_id', $recipient->recipient_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('recipient_category_id')
                                        <p class="mt-1 text-xs text-red-600 font-bold uppercase">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>



                        <!-- Detailed Beneficiary Breakdown -->
                        <div class="mb-10 p-10 bg-slate-50 rounded-4xl border border-slate-100 shadow-inner">
                            <h3 id="header_rincian_individu" class="text-sm font-black uppercase tracking-widest text-slate-400 mb-8">Rincian Sasaran (Jumlah Individu)</h3>
                            <div id="school_fields_container" class="grid grid-cols-1 md:grid-cols-4 gap-8">
                                <div id="siswa_field">
                                    <label for="jumlah_siswa" class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Siswa</label>
                                    <input type="number" name="jumlah_siswa" id="jumlah_siswa" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-green-500 focus:ring-green-500 py-3.5 px-4 font-bold text-slate-800" value="{{ old('jumlah_siswa', $recipient->jumlah_siswa) }}" min="0">
                                    @error('jumlah_siswa')
                                        <p class="mt-1 text-xs text-red-600 font-bold uppercase">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div id="guru_field">
                                    <label for="jumlah_guru" class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Guru</label>
                                    <input type="number" name="jumlah_guru" id="jumlah_guru" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-green-500 focus:ring-green-500 py-3.5 px-4 font-bold text-slate-800" value="{{ old('jumlah_guru', $recipient->jumlah_guru) }}" min="0">
                                    @error('jumlah_guru')
                                        <p class="mt-1 text-xs text-red-600 font-bold uppercase">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div id="tendik_field">
                                    <label for="jumlah_tendik" class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Staff/Tendik</label>
                                    <input type="number" name="jumlah_tendik" id="jumlah_tendik" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-green-500 focus:ring-green-500 py-3.5 px-4 font-bold text-slate-800" value="{{ old('jumlah_tendik', $recipient->jumlah_tendik) }}" min="0">
                                    @error('jumlah_tendik')
                                        <p class="mt-1 text-xs text-red-600 font-bold uppercase">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div id="lainnya_field">
                                    <label for="jumlah_lainnya" class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Lainnya</label>
                                    <input type="number" name="jumlah_lainnya" id="jumlah_lainnya" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-green-500 focus:ring-green-500 py-3.5 px-4 font-bold text-slate-800" value="{{ old('jumlah_lainnya', $recipient->jumlah_lainnya) }}" min="0">
                                    @error('jumlah_lainnya')
                                        <p class="mt-1 text-xs text-red-600 font-bold uppercase">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <!-- Non-School Single Field -->
                            <div id="non_school_field_container" style="display: none;">
                                <div>
                                    <label for="jumlah_kategori" id="label_jumlah_kategori" class="block text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Jumlah</label>
                                    <input type="number" name="jumlah_kategori" id="jumlah_kategori" class="mt-1 block w-full rounded-2xl border-slate-200 shadow-sm focus:border-green-500 focus:ring-green-500 py-3.5 px-4 font-bold text-slate-800" value="{{ old('jumlah_kategori', $recipient->jumlah_lainnya) }}" min="0">
                                </div>
                            </div>
                        </div>

                        <!-- Summary info -->
                        <div class="mb-12 p-10 bg-emerald-50/50 rounded-4xl border border-emerald-100/50 shadow-inner">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600 mb-2">Total Sasaran Penerima</h4>
                                    <p class="text-[10px] text-emerald-400 font-bold uppercase leading-tight tracking-wider max-w-[200px]">*Dihitung otomatis dari akumulasi rincian di atas</p>
                                </div>
                                <div class="text-5xl font-black text-emerald-600">
                                    <span id="display_total_penerima">{{ number_format($recipient->total_individu) }}</span>
                                    <span class="text-xs font-black uppercase tracking-widest ml-1">Jiwa</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-12 pt-10 border-t border-slate-100">
                            <a href="{{ route('admin.recipients.index') }}" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 mr-8 transition">Batal</a>
                            <button type="submit" class="inline-flex items-center px-10 py-4 bg-slate-900 border border-transparent rounded-2xl font-black text-[10px] text-white uppercase tracking-[0.2em] hover:bg-slate-800 transition shadow-xl shadow-slate-200">
                                {{ __('Perbarui Data Penerima') }}
                            </button>
                        </div>


                        <script>
                            function updateLabels() {
                                const categorySelect = document.getElementById('recipient_category_id');
                                const selectedValue = categorySelect.value;
                                const selectedText = categorySelect.options[categorySelect.selectedIndex]?.text || '';

                                const schoolKeywords = ['TK', 'SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTs', 'MA', 'MAK', 'Sekolah', 'Madrasah'];
                                
                                let isSchool = true;
                                if (selectedValue && selectedText && selectedText !== 'Pilih Kategori') {
                                    isSchool = schoolKeywords.some(keyword => {
                                        const regex = new RegExp('\\b' + keyword + '\\b', 'i');
                                        return regex.test(selectedText);
                                    });
                                }

                                const headerIndividu = document.getElementById('header_rincian_individu');
                                const schoolFieldsContainer = document.getElementById('school_fields_container');
                                const nonSchoolFieldContainer = document.getElementById('non_school_field_container');
                                const labelKategori = document.getElementById('label_jumlah_kategori');

                                let categoryName = selectedText.replace(/^(Jumlah\s+)/i, '').trim();

                                if (isSchool) {
                                    if (schoolFieldsContainer) schoolFieldsContainer.style.display = 'grid';
                                    if (nonSchoolFieldContainer) nonSchoolFieldContainer.style.display = 'none';
                                    if(headerIndividu) headerIndividu.textContent = 'Rincian Sasaran (Jumlah Individu)';

                                    // Reset values ONLY if called from event listener (user interaction)
                                    if (arguments.length > 0 && arguments[0] instanceof Event) {
                                        const kategoriInput = document.getElementById('jumlah_kategori');
                                        if (kategoriInput) kategoriInput.value = 0;
                                    }
                                } else {
                                    if (schoolFieldsContainer) schoolFieldsContainer.style.display = 'none';
                                    if (nonSchoolFieldContainer) nonSchoolFieldContainer.style.display = 'block';
                                    
                                    if(labelKategori) labelKategori.textContent = 'Jumlah ' + categoryName;
                                    if(headerIndividu) headerIndividu.textContent = 'Jumlah ' + categoryName;

                                    if (arguments.length > 0 && arguments[0] instanceof Event) {
                                        document.getElementById('jumlah_siswa').value = 0;
                                        document.getElementById('jumlah_guru').value = 0;
                                        document.getElementById('jumlah_tendik').value = 0;
                                        document.getElementById('jumlah_lainnya').value = 0;
                                    }
                                }
                                
                                calculateTotalIndividu();
                            }

                            function calculateTotalIndividu() {
                                const siswa = parseInt(document.getElementById('jumlah_siswa').value) || 0;
                                const guru = parseInt(document.getElementById('jumlah_guru').value) || 0;
                                const tendik = parseInt(document.getElementById('jumlah_tendik').value) || 0;
                                const lainnya = parseInt(document.getElementById('jumlah_lainnya').value) || 0;
                                const kategori = parseInt(document.getElementById('jumlah_kategori').value) || 0;
                                
                                const schoolFieldsContainer = document.getElementById('school_fields_container');
                                const isSchool = schoolFieldsContainer && schoolFieldsContainer.style.display !== 'none';
                                
                                const total = isSchool ? (siswa + guru + tendik + lainnya) : kategori;
                                
                                if (document.getElementById('display_total_penerima')) {
                                    document.getElementById('display_total_penerima').innerText = total.toLocaleString();
                                }
                            }

                            document.addEventListener('DOMContentLoaded', function() {
                                document.getElementById('recipient_category_id').addEventListener('change', updateLabels);
                                
                                ['jumlah_siswa', 'jumlah_guru', 'jumlah_tendik', 'jumlah_lainnya', 'jumlah_kategori'].forEach(id => {
                                    document.getElementById(id).addEventListener('input', calculateTotalIndividu);
                                });

                                // Initial calls
                                updateLabels();
                            });
                        </script>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

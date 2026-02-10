<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPPG Babadan - Program Makan Bergizi Gratis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 scroll-smooth" x-data="{ mobileMenu: false }">

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-nav border-b border-white/20 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    @if(!empty($settings['site_logo']))
                        <img src="{{ str_starts_with($settings['site_logo'], 'http') ? $settings['site_logo'] : asset('storage/' . $settings['site_logo']) }}" 
                             alt="{{ $settings['site_name'] ?? 'Logo' }}" 
                             class="h-12 w-auto object-contain">
                    @else
                        <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-green-200">B</div>
                    @endif
                    <span class="text-xl font-extrabold tracking-tight text-slate-800">{{ $settings['site_name'] ?? 'SPPG BABADAN' }}</span>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#hero" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition">Beranda</a>
                    <a href="#tentang" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition">Tentang Kami</a>
                    <a href="#menu" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition">Menu Gizi</a>
                    <a href="#galeri" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition">Galeri</a>
                    <a href="#berita" class="text-sm font-semibold text-slate-600 hover:text-green-600 transition">Berita</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 bg-green-600 text-white rounded-full text-sm font-bold hover:bg-green-700 transition shadow-md shadow-green-100">Dashboard</a>
                    @endauth
                </div>

                <!-- Mobile Button -->
                <button @click="mobileMenu = !mobileMenu" class="md:hidden text-slate-600 p-2">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    <svg x-show="mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" x-transition class="md:hidden bg-white border-t border-slate-100 p-4 space-y-4 shadow-xl">
            <a href="#hero" @click="mobileMenu = false" class="block text-slate-600 font-semibold">Beranda</a>
            <a href="#tentang" @click="mobileMenu = false" class="block text-slate-600 font-semibold">Tentang Kami</a>
            <a href="#menu" @click="mobileMenu = false" class="block text-slate-600 font-semibold">Menu Gizi</a>
            <a href="#galeri" @click="mobileMenu = false" class="block text-slate-600 font-semibold">Galeri</a>
            <a href="#berita" @click="mobileMenu = false" class="block text-slate-600 font-semibold">Berita</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-[600px] h-[600px] bg-green-100 rounded-full blur-3xl opacity-50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <span class="inline-block px-4 py-2 bg-green-50 text-green-700 rounded-full text-xs font-bold uppercase tracking-widest mb-6 border border-green-100">Program Nutrisi Nasional</span>
                <h1 class="text-5xl lg:text-7xl font-black text-slate-900 leading-[1.1] mb-6 tracking-tight">
                    {{ $settings['hero_title'] ?? 'Nutrisi Tepat untuk Generasi Hebat' }}
                </h1>
                <p class="text-lg text-slate-600 mb-10 leading-relaxed font-medium">
                    {{ $settings['hero_subtitle'] ?? 'Program Satuan Pelayanan Pangan Bergizi (SPPG) mendukung tumbuh kembang anak dengan menu gizi seimbang dan higienis.' }}
                </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#menu" class="px-8 py-4 bg-green-600 text-white rounded-2xl font-bold hover:bg-green-700 transition transform hover:-translate-y-1 shadow-xl shadow-green-200">Lihat Menu Hari Ini</a>
                        <a href="#tentang" class="px-8 py-4 bg-white text-slate-700 border border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition transform hover:-translate-y-1">Tentang Program</a>
                    </div>
                </div>
                <div class="relative" data-aos="fade-left" data-aos-delay="200">
                    <div class="aspect-square bg-slate-200 rounded-[2.5rem] overflow-hidden shadow-2xl rotate-3 relative z-10">
                        @if(!empty($settings['hero_image']))
                            <img src="{{ str_starts_with($settings['hero_image'], 'http') ? $settings['hero_image'] : asset('storage/' . $settings['hero_image']) }}" 
                                class="w-full h-full object-cover transform hover:scale-110 transition duration-700" 
                                alt="Banner Hero">
                        @endif
                    </div>
                    <div class="absolute -bottom-6 -left-6 w-48 h-48 bg-white p-4 rounded-3xl shadow-2xl -rotate-6 z-20 hidden sm:block" data-aos="zoom-in" data-aos-delay="400">
                        <div class="w-full h-full bg-green-50 rounded-2xl flex flex-col items-center justify-center p-4">
                            <span class="text-4xl font-bold text-green-600">100%</span>
                            <span class="text-[10px] text-center font-bold text-slate-500 uppercase mt-2 leading-tight">Bahan Pangan Lokal & Segar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-slate-900 rounded-[3rem] p-10 lg:p-16 shadow-2xl relative overflow-hidden group" data-aos="zoom-in-up">
                <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_top_right,rgba(34,197,94,0.15),transparent)]"></div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 relative z-10">
                    @foreach($category_stats as $index => $category)
                    <div class="text-center group" data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
                        <div class="text-4xl font-extrabold text-white mb-2 group-hover:scale-110 transition duration-300">
                            {{ number_format($category->total_penerima ?? 0) }}
                        </div>
                        <div class="text-green-400 font-bold uppercase tracking-widest text-[10px]"> {{ $category->name }}</div>
                    </div>
                    @endforeach
                    <div class="text-center group border-l border-white/10 pl-4" data-aos="fade-up" data-aos-delay="{{ 100 * ($category_stats->count() + 1) }}">
                        <div class="text-4xl font-extrabold text-white mb-2 group-hover:scale-110 transition duration-300">
                            {{ number_format($stats['total_realisasi']) }}
                        </div>
                        <div class="text-blue-400 font-bold uppercase tracking-widest text-[10px]">Total Realisasi Manfaat</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Transparency Section -->
    <section id="transparansi" class="py-12 bg-slate-50" data-aos="fade-up" x-data="{ 
        search: '', 
        categoryFilter: 'all',
        isSchool(category) {
            if (!category) return false;
            const schools = ['TK', 'SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTs', 'MA', 'MAK', 'Sekolah', 'Madrasah'];
            return schools.some(s => {
                const regex = new RegExp('\\b' + s + '\\b', 'i');
                return regex.test(category);
            });
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <span class="text-green-600 font-black text-xs uppercase tracking-[0.3em] mb-4 inline-block">Transparansi Data</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mb-4 tracking-tight">Data Penerima <span class="text-green-600 italic">Manfaat</span></h2>
                <p class="text-slate-600 max-w-2xl mx-auto font-medium text-sm">Berikut adalah detail data sekolah/penerima manfaat program makan bergizi gratis di Desa Babadan.</p>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-slate-100">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row gap-4 justify-between items-center">
                    <div class="relative w-full md:w-64">
                        <input x-model="search" type="text" placeholder="Cari nama sekolah..." class="w-full pl-10 pr-4 py-2 rounded-xl border-slate-200 focus:border-green-500 focus:ring focus:ring-green-200 focus:ring-opacity-50 text-sm font-bold text-slate-700">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <select x-model="categoryFilter" class="w-full md:w-auto px-4 py-2 rounded-xl border-slate-200 focus:border-green-500 focus:ring focus:ring-green-200 focus:ring-opacity-50 text-sm font-bold text-slate-600">
                        <option value="all">Semua Kategori</option>
                        @foreach($category_stats as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-black text-[10px] tracking-[0.2em]">
                            <tr>
                                <th class="px-6 py-4 text-left">Nama Penerima/Sekolah</th>
                                <th class="px-6 py-4 text-left">Kategori</th>
                                <th class="px-6 py-4 text-right">Jumlah Penerima</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($paginatedRecipients as $recipient)
                                <tr class="hover:bg-slate-50/80 transition group" 
                                    x-show="(search === '' || '{{ strtolower($recipient->nama_penerima) }}'.includes(search.toLowerCase())) && (categoryFilter === 'all' || categoryFilter === '{{ $recipient->category->name }}')">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-800">{{ $recipient->nama_penerima }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide bg-white border border-slate-200 text-slate-500">
                                            {{ $recipient->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <span class="font-bold text-slate-900">{{ number_format($recipient->total_individu) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                            <tr x-show="$el.previousElementSibling.children.length === 0" style="display: none;">
                                <td colspan="3" class="px-6 py-8 text-center text-slate-500 font-medium italic">
                                    Data tidak ditemukan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8 px-4 sm:px-0">
                {{ $paginatedRecipients->links() }}
            </div>
        </div>
    </section>

    <!-- Menu Gizi Section -->
    <section id="menu" class="py-24 bg-white" x-data="{ 
        activeCategory: 'all',
        currentSlide: 0,
        autoplayInterval: null,
        menus: {{ json_encode($menus->values()->toArray()) }},
        get filteredMenus() {
            if (this.activeCategory === 'all') {
                return this.menus;
            }
            return this.menus.filter(menu => menu.kategori === this.activeCategory);
        },
        get totalSlides() {
            return this.filteredMenus.length;
        },
        nextSlide() {
            if (this.totalSlides > 0) {
                this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            }
        },
        prevSlide() {
            if (this.totalSlides > 0) {
                this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
            }
        },
        goToSlide(index) {
            this.currentSlide = index;
        },
        changeCategory(category) {
            this.activeCategory = category;
            this.currentSlide = 0;
            this.stopAutoplay();
            if (this.totalSlides > 0) {
                this.startAutoplay();
            }
        },
        startAutoplay() {
            this.stopAutoplay();
            if (this.totalSlides > 1) {
                this.autoplayInterval = setInterval(() => {
                    this.nextSlide();
                }, 5000);
            }
        },
        stopAutoplay() {
            if (this.autoplayInterval) {
                clearInterval(this.autoplayInterval);
                this.autoplayInterval = null;
            }
        }
    }" x-init="if (totalSlides > 0) startAutoplay()" @mouseenter="stopAutoplay()" @mouseleave="if (totalSlides > 0) startAutoplay()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-extrabold text-slate-900 mb-4 tracking-tight">Menu Gizi Berimbang</h2>
            <p class="text-slate-600 max-w-2xl mx-auto font-medium">Dirancang khusus oleh ahli gizi untuk memenuhi kebutuhan harian anak berdasarkan kategori tingkat sekolah.</p>
            
            <!-- Category Filter Buttons -->
            <div class="flex justify-center flex-wrap gap-3 mt-10">
                <button @click="changeCategory('all')" 
                    :class="activeCategory === 'all' ? 'bg-green-600 text-white shadow-lg shadow-green-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-6 py-3 rounded-full font-bold transition duration-300 uppercase tracking-wider text-[10px] sm:text-xs">
                    Semua Menu
                </button>
                @foreach($categories as $category)
                <button @click="changeCategory('{{ $category }}')" 
                    :class="activeCategory === '{{ $category }}' ? 'bg-green-600 text-white shadow-lg shadow-green-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-6 py-3 rounded-full font-bold transition duration-300 uppercase tracking-wider text-[10px] sm:text-xs">
                    {{ $category }}
                </button>
                @endforeach
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Carousel Container -->
            <div class="max-w-5xl mx-auto relative">
                <template x-if="filteredMenus.length === 0">
                    <div class="col-span-full py-12 text-center">
                        <div class="inline-block p-4 rounded-full bg-slate-50 mb-4">
                            <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Belum Ada Menu</h3>
                        <p class="text-slate-500 text-sm mt-2">Tidak ada menu untuk kategori ini pada hari ini.</p>
                    </div>
                </template>

                <template x-for="(menu, index) in filteredMenus" :key="index">
                    <div x-show="currentSlide === index" 
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 transform translate-x-8"
                        x-transition:enter-end="opacity-100 transform translate-x-0"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 transform translate-x-0"
                        x-transition:leave-end="opacity-0 transform -translate-x-8"
                        class="bg-white rounded-[2.5rem] overflow-hidden shadow-2xl shadow-slate-200/50 border border-slate-100 flex flex-col md:flex-row group hover:shadow-3xl transition duration-500">
                        
                        <!-- Menu Image (Left) -->
                        <div class="md:w-2/5 relative overflow-hidden">
                            <img :src="menu.foto.startsWith('http') ? menu.foto : '{{ asset('storage') }}/' + menu.foto" 
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-700 min-h-[250px]" 
                                :alt="menu.nama_menu">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                                <span class="text-white text-xs font-bold uppercase tracking-widest" x-text="menu.kategori"></span>
                            </div>
                        </div>

                        <!-- Menu Details (Right) -->
                        <div class="p-8 md:w-3/5 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-6">
                                    <h3 class="text-4xl font-black text-slate-900 leading-tight group-hover:text-green-600 transition duration-300" x-text="menu.nama_menu">
                                    </h3>
                                    <span class="px-4 py-1.5 bg-green-50 text-green-600 rounded-full text-xs font-black uppercase tracking-wider border border-green-100 whitespace-nowrap ml-4" x-text="menu.kategori"></span>
                                </div>
                                
                                <div class="mb-10">
                                    <div class="flex items-center space-x-2 mb-4">
                                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                        <span class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Bahan Utama</span>
                                    </div>
                                    <p class="text-slate-600 text-lg leading-relaxed font-medium" x-text="menu.bahan || 'Bahan pangan lokal pilihan, segar, dan higienis.'">
                                    </p>
                                </div>
                            </div>

                            <!-- Nutrition Stats -->
                            <div class="grid grid-cols-3 gap-4 pt-8 border-t border-slate-100">
                                <div class="text-center p-4 bg-slate-50 rounded-2xl group/stat hover:bg-green-50 transition duration-300 border border-transparent hover:border-green-100">
                                    <span class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 group-hover/stat:text-green-600">Kalori</span>
                                    <span class="font-black text-slate-900 text-2xl group-hover/stat:text-green-700"><span x-text="menu.kalori"></span><span class="text-sm ml-1">kcal</span></span>
                                </div>
                                <div class="text-center p-4 bg-slate-50 rounded-2xl group/stat hover:bg-green-50 transition duration-300 border border-transparent hover:border-green-100">
                                    <span class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 group-hover/stat:text-green-600">Protein</span>
                                    <span class="font-black text-slate-900 text-2xl group-hover/stat:text-green-700"><span x-text="menu.protein"></span><span class="text-sm ml-1">g</span></span>
                                </div>
                                <div class="text-center p-4 bg-slate-50 rounded-2xl group/stat hover:bg-green-50 transition duration-300 border border-transparent hover:border-green-100">
                                    <span class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 group-hover/stat:text-green-600">Vitamin</span>
                                    <span class="font-black text-slate-900 text-2xl group-hover/stat:text-green-700"><span x-text="menu.vitamin"></span><span class="text-sm ml-1">%</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Navigation Arrows (only show if more than 1 menu in filtered category) -->
                <template x-if="totalSlides > 1">
                    <div>
                        <button @click="prevSlide()" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 lg:-translate-x-16 w-14 h-14 bg-white rounded-full shadow-2xl flex items-center justify-center text-slate-700 hover:bg-green-600 hover:text-white transition duration-300 z-10 group">
                            <svg class="w-6 h-6 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button @click="nextSlide()" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 lg:translate-x-16 w-14 h-14 bg-white rounded-full shadow-2xl flex items-center justify-center text-slate-700 hover:bg-green-600 hover:text-white transition duration-300 z-10 group">
                            <svg class="w-6 h-6 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                </template>

                <!-- Indicators (only show if more than 1 menu in filtered category) -->
                <template x-if="totalSlides > 1">
                    <div class="flex justify-center gap-3 mt-8">
                        <template x-for="(menu, index) in filteredMenus" :key="index">
                            <button @click="goToSlide(index)" 
                                :class="currentSlide === index ? 'w-12 bg-green-600' : 'w-3 bg-slate-300 hover:bg-slate-400'" 
                                class="h-3 rounded-full transition-all duration-300"></button>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:flex items-center gap-20">
                <div class="lg:w-1/2 mb-12 lg:mb-0">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="h-64 bg-slate-200 rounded-[2rem] overflow-hidden shadow-2xl">
                                @if(!empty($settings['about_image_3']))
                                    <img src="{{ str_starts_with($settings['about_image_3'], 'http') ? $settings['about_image_3'] : asset('storage/' . $settings['about_image_3']) }}" class="w-full h-full object-cover" alt="Visi Misi">
                                @else
                                    <img src="https://images.unsplash.com/photo-1481349510350-aa3da1757820?auto=format&fit=crop&q=80&w=400" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="h-40 bg-green-500 rounded-[2rem] flex flex-col items-center justify-center p-6 text-white text-center shadow-2xl">
                                <span class="text-4xl font-black">{{ date('Y') }}</span>
                                <span class="text-xs font-bold uppercase tracking-widest mt-2 uppercase">Visi Indonesia Emas</span>
                            </div>
                        </div>
                        <div class="pt-12 space-y-4">
                            <div class="rounded-3xl overflow-hidden shadow-2xl h-48 sm:h-64 mt-8 sm:mt-12 group">
                                @if(!empty($settings['about_image_1']))
                                    <img src="{{ str_starts_with($settings['about_image_1'], 'http') ? $settings['about_image_1'] : asset('storage/' . $settings['about_image_1']) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Kitchen Hygiene">
                                @endif
                            </div>
                            <div class="rounded-3xl overflow-hidden shadow-2xl h-48 sm:h-64 sm:mt-0 group">
                                @if(!empty($settings['about_image_2']))
                                    <img src="{{ str_starts_with($settings['about_image_2'], 'http') ? $settings['about_image_2'] : asset('storage/' . $settings['about_image_2']) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Healthy Community">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <span class="text-green-600 font-black text-xs uppercase tracking-[0.3em] mb-4 inline-block" data-aos="fade-left">Mengenal SPPG Babadan</span>
                    <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900 mb-8 leading-tight tracking-tighter italic" data-aos="fade-left" data-aos-delay="100">Investasi Terbaik adalah Nutrisi untuk <span class="text-green-600">Masa Depan.</span></h2>
                    <div class="space-y-6 text-slate-600 font-medium leading-relaxed" data-aos="fade-left" data-aos-delay="200">
                        <p>Satuan Pelayanan Program Gizi (SPPG) Desa Babadan merupakan inisiatif pemerintah desa dalam rangka mendukung program nasional percepatan perbaikan gizi masyarakat.</p>
                        <p>Fasilitas kami dilengkapi dengan dapur higienis standar dinas kesehatan, pengawasan ketat kualitas bahan baku, dan sistem distribusi yang efisien menjangkau pelosok desa.</p>
                    </div>
                    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex shrink-0 items-center justify-center text-green-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800 mb-1">Dapur Higienis</h4>
                                <p class="text-xs text-slate-500 font-medium">Standar sanitasi terjamin oleh tenaga profesional.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex shrink-0 items-center justify-center text-green-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800 mb-1">Pengawasan Gizi</h4>
                                <p class="text-xs text-slate-500 font-medium">Menu dikontrol oleh ahli gizi bersertifikat.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Documentation / Gallery Section -->
    <section id="galeri" class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6" data-aos="fade-up">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-2 bg-green-50 text-green-700 rounded-full text-[10px] font-black uppercase tracking-[0.2em] mb-6 border border-green-100 italic">Dokumentasi & Kegiatan</span>
                    <h2 class="text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                        Melihat Dekat <span class="text-green-600 italic">Pelaksanaan</span> Program
                    </h2>
                </div>
                <p class="text-slate-500 font-medium max-w-xs md:text-right">
                    Transparansi pelaksanaan program gizi harian melalui dokumentasi visual kegiatan kami di lapangan.
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @foreach($galleries->take(9) as $index => $gallery)
                <div class="group relative aspect-square rounded-[2rem] overflow-hidden shadow-2xl border border-slate-100 bg-slate-100 transition duration-500 hover:-translate-y-2" data-aos="zoom-in" data-aos-delay="{{ 100 * ($index % 3) }}">
                    <img src="{{ str_starts_with($gallery->foto, 'http') ? $gallery->foto : asset('storage/' . $gallery->foto) }}" 
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-700" 
                        alt="{{ $gallery->judul }}">
                    <div class="absolute inset-x-0 bottom-0 p-8 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        <h3 class="text-white text-lg font-black leading-tight">{{ $gallery->judul }}</h3>
                        <p class="text-green-400 text-[10px] font-black uppercase tracking-[0.2em] mt-2 italic">Kegiatan Operasional</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimoni" class="py-24 bg-slate-900 overflow-hidden relative" x-data="{ 
        scrollContainer: null,
        scroll(direction) {
            const container = this.$refs.slider;
            const scrollAmount = container.offsetWidth * 0.8;
            container.scrollBy({
                left: direction === 'right' ? scrollAmount : -scrollAmount,
                behavior: 'smooth'
            });
        }
    }">
        <div class="absolute top-0 right-0 w-96 h-96 bg-green-500 blur-[150px] opacity-20 -mr-48 -mt-48"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end mb-4 gap-8">
                <div class="max-w-2xl">
                    <span class="text-green-400 font-black text-xs uppercase tracking-[0.3em] mb-4 inline-block">Testimoni & Harapan</span>
                    <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-4 tracking-tight">Apa Kata <span class="text-green-500 italic">Mereka?</span></h2>
                </div>
                <div class="flex gap-4">
                    <button @click="scroll('left')" class="w-14 h-14 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center text-white hover:bg-green-600 hover:border-green-600 transition duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button @click="scroll('right')" class="w-14 h-14 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center text-white hover:bg-green-600 hover:border-green-600 transition duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>
            
            <div x-ref="slider" class="flex gap-8 overflow-x-auto snap-x snap-mandatory scrollbar-hide pt-12 pb-12 -mx-4 px-4 sm:mx-0 sm:px-0" style="scrollbar-width: none; -ms-overflow-style: none;">
                @foreach($testimonials as $testi)
                <div class="min-w-[320px] md:min-w-[400px] snap-center bg-white/5 backdrop-blur-xl p-10 rounded-[2.5rem] border border-white/10 relative group hover:bg-white/10 transition">
                    <div class="absolute -top-10 left-10">
                        <div class="w-20 h-20 rounded-[1.5rem] border-4 border-slate-900 overflow-hidden shadow-2xl rotate-6 group-hover:rotate-0 transition duration-500">
                            @if($testi->foto)
                                <img src="{{ asset('storage/' . $testi->foto) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-slate-800 flex items-center justify-center text-white text-xl font-black">
                                    {{ substr($testi->nama, 0, 1) }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="mt-10">
                        <div class="text-slate-400 text-sm mb-6 leading-relaxed italic font-medium">
                            "{{ $testi->isi }}"
                        </div>
                        <div>
                            <div class="text-white font-black text-lg">{{ $testi->nama }}</div>
                            <div class="text-green-400 text-xs font-bold uppercase tracking-widest mt-1">{{ $testi->jabatan }} @ {{ $testi->instansi }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- News/Posts Section -->
    <section id="berita" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-end mb-16 gap-4" data-aos="fade-up">
            <div class="max-w-2xl">
                <h2 class="text-4xl font-extrabold text-slate-900 mb-4 tracking-tight">Berita & <span class="text-green-600 italic">Informasi</span></h2>
                <p class="text-slate-600 font-medium">Kabari terbaru seputar pelaksanaan program gizi gratis dan pengumuman untuk orang tua siswa.</p>
            </div>
            <a href="{{ route('posts.index') }}" class="px-6 py-3 bg-slate-100 text-slate-700 rounded-full font-bold hover:bg-slate-200 transition text-sm">Lihat Semua Berita</a>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-10 leading-relaxed font-medium">
                @foreach($posts as $index => $post)
                <article class="group relative" data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}">
                    <div class="aspect-video bg-slate-100 rounded-[2rem] overflow-hidden mb-6 shadow-xl border border-slate-50 transition duration-500 group-hover:shadow-2xl">
                        @if($post->gambar)
                            <img src="{{ asset('storage/' . $post->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-[10px] font-black uppercase text-slate-900 tracking-widest shadow-sm">News</div>
                    </div>
                    <div>
                        <div class="text-xs text-green-600 font-black uppercase tracking-widest mb-3">{{ $post->created_at->format('d M, Y') }}</div>
                        <h3 class="text-2xl font-black text-slate-900 mb-4 group-hover:text-green-600 transition leading-tight">{{ $post->judul }}</h3>
                        <p class="text-slate-500 line-clamp-2 text-[15px] mb-6">{{ strip_tags($post->isi) }}</p>
                        <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center text-sm font-black text-slate-900 hover:text-green-600 transition gap-2">
                            Baca Selengkapnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonial Submission Section -->
    <section id="kirim-testimoni" class="py-24 bg-slate-50 overflow-hidden" x-data="{ 
        showAlert: {{ session('success') ? 'true' : 'false' }},
        loading: false 
    }" x-init="if(showAlert) setTimeout(() => showAlert = false, 5000)">
        
        <!-- Global Success Alert (Animated) -->
        <template x-if="showAlert">
            <div x-show="showAlert" 
                 x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 -translate-y-12"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-12"
                 class="fixed top-24 inset-x-4 z-[100] flex justify-center pointer-events-none">
                <div class="bg-white/90 backdrop-blur-2xl border border-green-200 px-8 py-4 rounded-[2rem] shadow-2xl shadow-green-200/50 flex items-center gap-4 pointer-events-auto">
                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="text-slate-900 font-black text-sm uppercase tracking-tight">Berhasil Terkirim!</p>
                        <p class="text-slate-500 text-xs font-bold italic">{{ session('success') }}</p>
                    </div>
                    <button @click="showAlert = false" class="ml-4 text-slate-400 hover:text-slate-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        </template>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[3rem] p-10 lg:p-16 shadow-2xl border border-slate-100" data-aos="zoom-in">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4 tracking-tight">Kirim <span class="text-green-600">Testimoni</span> Anda</h2>
                    <p class="text-slate-500 font-medium">Bagikan pengalaman Anda mengenai program makan bergizi gratis ini.</p>
                </div>

                <form action="{{ route('testimonials.store') }}" 
                      method="POST" 
                      enctype="multipart/form-data" 
                      class="space-y-6"
                      @submit="loading = true">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-4">Nama Lengkap</label>
                            <input type="text" name="nama" required class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-green-500 font-bold text-slate-700 placeholder:text-slate-300 transition" placeholder="Contoh: Budi Santoso">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-4">Jabatan</label>
                            <input type="text" name="jabatan" required class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-green-500 font-bold text-slate-700 placeholder:text-slate-300 transition" placeholder="Contoh: Orang Tua Siswa">
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-4">Instansi/Sekolah</label>
                            <input type="text" name="instansi" required class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-green-500 font-bold text-slate-700 placeholder:text-slate-300 transition" placeholder="Contoh: SDN 1 Babadan">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-4">Foto Profil (Opsional)</label>
                            <input type="file" name="foto" class="w-full px-6 py-3.5 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-green-500 font-bold text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-green-600 file:text-white hover:file:bg-green-700 transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-4">Isi Testimoni</label>
                        <textarea name="isi" required rows="4" class="w-full px-6 py-4 bg-slate-50 border-none rounded-3xl focus:ring-2 focus:ring-green-500 font-bold text-slate-700 placeholder:text-slate-300 transition" placeholder="Tuliskan pengalaman atau harapan Anda..."></textarea>
                    </div>
                    <div class="text-center pt-4">
                        <button type="submit" 
                                :disabled="loading"
                                class="px-12 py-5 bg-green-600 text-white rounded-2xl font-black hover:bg-green-700 transition shadow-xl shadow-green-100 transform hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center gap-3">
                            <span x-show="!loading">Kirim Testimoni Sekarang</span>
                            <span x-show="loading" class="inline-flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Sedang Mengirim...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-50 pt-24 pb-12 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-12 mb-20">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-8">
                        @if(!empty($settings['site_logo']))
                            <img src="{{ str_starts_with($settings['site_logo'], 'http') ? $settings['site_logo'] : asset('storage/' . $settings['site_logo']) }}" 
                                 alt="{{ $settings['site_name'] ?? 'Logo' }}" 
                                 class="h-12 w-auto object-contain">
                        @else
                            <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center text-white font-black text-2xl shadow-xl shadow-green-200">
                                {{ substr($settings['site_name'] ?? 'B', 0, 1) }}
                            </div>
                        @endif
                        <span class="text-2xl font-extrabold tracking-tight text-slate-900 italic uppercase">
                            {{ $settings['site_name'] ?? 'SPPG BABADAN' }}
                        </span>
                    </div>
                    <p class="text-slate-500 font-medium max-w-sm mb-10 leading-relaxed italic">
                        {{ $settings['site_footer_description'] ?? 'Membangun masa depan desa melalui asupan nutrisi berkualitas untuk anak sekolah. Kami percaya setiap anak berhak mendapatkan makanan bergizi untuk pertumbuhan maksimal.' }}
                    </p>
                    <div class="flex gap-4">
                        <a href="{{ $settings['site_facebook'] ?? '#' }}" class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-slate-600 shadow-sm border border-slate-100 hover:bg-green-600 hover:text-white transition duration-300">
                            <span class="sr-only">Facebook</span>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path></svg>
                        </a>
                        <a href="{{ $settings['site_instagram'] ?? '#' }}" class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-slate-600 shadow-sm border border-slate-100 hover:bg-green-600 hover:text-white transition duration-300">
                            <span class="sr-only">Instagram</span>
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm0 2a3 3 0 00-3 3v10a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H7z"></path></svg>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="font-black text-slate-900 uppercase tracking-widest text-xs mb-8">Tautan Cepat</h4>
                    <ul class="space-y-4 text-sm font-bold text-slate-500 italic">
                        <li><a href="#hero" class="hover:text-green-600 transition">Beranda</a></li>
                        <li><a href="#tentang" class="hover:text-green-600 transition">Tentang Kami</a></li>
                        <li><a href="#menu" class="hover:text-green-600 transition">Menu Gizi</a></li>
                        <li><a href="#galeri" class="hover:text-green-600 transition">Dokumentasi</a></li>
                        <li><a href="#berita" class="hover:text-green-600 transition">Berita</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-black text-slate-900 uppercase tracking-widest text-xs mb-8">Hubungi Kami</h4>
                    <ul class="space-y-4 text-sm font-bold text-slate-500 italic leading-relaxed">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            {{ $settings['site_address'] ?? 'Kantor Pemerintah Desa Babadan, Kec. Babadan, Kab. Ponorogo' }}
                        </li>
                        @if(!empty($settings['site_email1']))
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            {{ $settings['site_email1'] }}
                        </li>
                        @endif
                        @if(!empty($settings['site_email2']))
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            {{ $settings['site_email2'] }}
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="pt-12 border-t border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-bold text-slate-400 italic">
                <p>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'SPPG Desa Babadan' }}. Seluruh hak cipta dilindungi.</p>
                <div class="flex gap-8">
                    <a href="#" class="hover:text-green-600 transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-green-600 transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
            easing: 'ease-in-out-cubic'
        });
    </script>
</body>
</html>

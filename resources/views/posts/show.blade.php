<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->judul }} - {{ $settings['site_name'] ?? 'SPPG BABADAN' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .prose img {
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
    </style>
</head>
<body class="bg-white text-slate-900 scroll-smooth">

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-nav border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    @if(!empty($settings['site_logo']))
                        <img src="{{ str_starts_with($settings['site_logo'], 'http') ? $settings['site_logo'] : asset('storage/' . $settings['site_logo']) }}" 
                             alt="Logo" class="h-10 w-auto object-contain">
                    @else
                        <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-green-200">B</div>
                    @endif
                    <span class="text-xl font-extrabold tracking-tight text-slate-800">{{ $settings['site_name'] ?? 'SPPG BABADAN' }}</span>
                </a>
                
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="px-5 py-2.5 bg-slate-100 text-slate-700 rounded-full text-sm font-bold hover:bg-slate-200 transition">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Post Title -->
    <main class="pt-32 pb-20 overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <!-- Breadcrumb -->
            <nav class="flex mb-8 text-xs font-black uppercase tracking-widest text-slate-400 gap-2">
                <a href="{{ route('home') }}" class="hover:text-green-600">Beranda</a>
                <span>/</span>
                <span class="text-green-600">Berita & Informasi</span>
            </nav>

            <!-- Meta info -->
            <div class="flex items-center gap-4 mb-6">
                <span class="px-4 py-1.5 bg-green-50 text-green-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-100 italic">News</span>
                <div class="h-1 w-1 bg-slate-300 rounded-full"></div>
                <time class="text-xs font-bold text-slate-500">{{ $post->created_at->format('d F Y') }}</time>
            </div>

            <!-- Title -->
            <h1 class="text-4xl lg:text-5xl font-black text-slate-900 leading-tight mb-10 tracking-tight">
                {{ $post->judul }}
            </h1>

            <!-- Featured Image -->
            @if($post->gambar)
                <div class="aspect-video mb-12 rounded-[2.5rem] overflow-hidden shadow-2xl border border-slate-100">
                    <img src="{{ asset('storage/' . $post->gambar) }}" 
                        class="w-full h-full object-cover" 
                        alt="{{ $post->judul }}">
                </div>
            @endif

            <!-- Content Area -->
            <div class="grid lg:grid-cols-12 gap-12">
                <!-- Article -->
                <article class="lg:col-span-8">
                    <div class="prose prose-slate prose-lg max-w-none prose-headings:font-black prose-headings:tracking-tight prose-a:text-green-600 prose-img:rounded-3xl font-medium leading-relaxed text-slate-600">
                        {!! $post->isi !!}
                    </div>

                    <!-- Tags / Bottom Meta -->
                    <div class="mt-16 pt-10 border-t border-slate-100">
                        <div class="flex flex-wrap gap-2">
                            <span class="px-4 py-2 bg-slate-50 text-slate-500 rounded-xl text-xs font-bold">#GiziGratis</span>
                            <span class="px-4 py-2 bg-slate-50 text-slate-500 rounded-xl text-xs font-bold">#BabadanSehat</span>
                            <span class="px-4 py-2 bg-slate-50 text-slate-500 rounded-xl text-xs font-bold">#SppgBabadan</span>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="mt-12 p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Terima Kasih</p>
                            <p class="text-sm font-bold text-slate-800">Telah membaca laporan kami.</p>
                        </div>
                        <a href="{{ route('home') }}" class="px-6 py-3 bg-white text-slate-900 font-black text-xs uppercase tracking-widest rounded-xl shadow-sm border border-slate-200 hover:bg-slate-50 transition"> Kembali </a>
                    </div>
                </article>

                <!-- Sidebar -->
                <aside class="lg:col-span-4 space-y-10">
                    <!-- Recent Posts -->
                    <div class="bg-white rounded-4xl p-8 border border-slate-100 shadow-xl shadow-slate-100/50">
                        <h4 class="text-sm font-black uppercase tracking-widest text-slate-900 mb-6">Berita Terbaru</h4>
                        <div class="space-y-6">
                            @foreach($recent_posts as $recent)
                            <a href="{{ route('posts.show', $recent) }}" class="group block">
                                <div class="flex gap-4">
                                    <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden bg-slate-100 border border-slate-100">
                                        @if($recent->gambar)
                                            <img src="{{ asset('storage/' . $recent->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                        @endif
                                    </div>
                                    <div class="overflow-hidden">
                                        <h5 class="text-sm font-black text-slate-800 group-hover:text-green-600 transition line-clamp-2 leading-tight mb-1">{{ $recent->judul }}</h5>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $recent->created_at->format('d M, Y') }}</p>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Social Share -->
                    <div class="bg-green-600 rounded-4xl p-8 text-white shadow-xl shadow-green-200">
                        <h4 class="text-xs font-black uppercase tracking-widest mb-4">Bagikan Informasi</h4>
                        <p class="text-sm font-medium mb-6 opacity-90">Ayo sebar pesan kebaikan ini ke media sosial Anda.</p>
                        <div class="flex gap-3">
                            <button class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center hover:bg-white/30 transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </button>
                            <button class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center hover:bg-white/30 transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </button>
                            <button class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center hover:bg-white/30 transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm4.441 16.892c-2.102 2.102-4.204 4.204-6.306 6.306-2.102-2.102-4.204-4.204-6.306-6.306 2.102-2.102 4.204-4.204 6.306-6.306 2.102 2.102 4.204 4.204 6.306 6.306zm-4.441-1.392c-1.381 0-2.5-1.119-2.5-2.5s1.119-2.5 2.5-2.5 2.5 1.119 2.5 2.5-1.119 2.5-2.5 2.5z"/></svg>
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-50 border-t border-slate-100 py-12 text-center">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'SPPG BABADAN' }}. Seluruh Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>

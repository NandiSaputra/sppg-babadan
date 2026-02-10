<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Informasi - {{ $settings['site_name'] ?? 'SPPG BABADAN' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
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

    <!-- Content -->
    <main class="pt-32 pb-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="max-w-2xl mb-16">
                <nav class="flex mb-8 text-xs font-black uppercase tracking-widest text-slate-400 gap-2">
                    <a href="{{ route('home') }}" class="hover:text-green-600 transition">Beranda</a>
                    <span>/</span>
                    <span class="text-green-600">Berita & Informasi</span>
                </nav>
                <h1 class="text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight mb-6">
                    Kumpulan Berita <span class="text-green-600 italic">& Laporan</span> Program
                </h1>
                <p class="text-slate-600 font-medium text-lg leading-relaxed">
                    Ikuti perkembangan terbaru dan transparansi pelaksanaan program nutrisi gratis di Desa Babadan.
                </p>
            </div>

            <!-- Posts Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($posts as $post)
                <article class="group relative bg-white">
                    <div class="aspect-video bg-slate-100 rounded-[2.5rem] overflow-hidden mb-8 shadow-xl border border-slate-50 transition duration-500 group-hover:shadow-2xl group-hover:-translate-y-2">
                        @if($post->gambar)
                            <img src="{{ asset('storage/' . $post->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                            </div>
                        @endif
                        <div class="absolute top-6 right-6 bg-white/95 backdrop-blur px-4 py-1.5 rounded-full text-[10px] font-black uppercase text-slate-900 tracking-widest shadow-sm">News</div>
                    </div>
                    <div class="px-2">
                        <div class="text-xs text-green-600 font-black uppercase tracking-widest mb-4 inline-flex items-center gap-2">
                            <span class="w-8 h-px bg-green-200"></span>
                            {{ $post->created_at->format('d M, Y') }}
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-4 group-hover:text-green-600 transition leading-tight line-clamp-2">{{ $post->judul }}</h3>
                        <p class="text-slate-500 line-clamp-2 text-[15px] mb-8 font-medium leading-relaxed">{{ strip_tags($post->isi) }}</p>
                        <a href="{{ route('posts.show', $post) }}" class="inline-flex items-center text-sm font-black text-slate-900 hover:text-green-600 transition gap-3 group/link">
                            Baca Selengkapnya
                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center group-hover/link:bg-green-600 group-hover/link:text-white transition shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </div>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-20">
                {{ $posts->links() }}
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-50 border-t border-slate-100 py-12 text-center">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'SPPG BABADAN' }}. Seluruh Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>

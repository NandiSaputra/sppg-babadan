<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Landing Page') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
                            <p class="font-bold">Berhasil!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        
                        <!-- General Settings -->
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Pengaturan Umum & Navbar</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($settings->whereIn('key', ['site_name', 'site_logo']) as $setting)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ $setting->display_name }}</label>
                                        @if($setting->type === 'image')
                                            <div class="flex items-center space-x-4">
                                                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden border">
                                                    @if($setting->value)
                                                        <img src="{{ str_starts_with($setting->value, 'http') ? $setting->value : asset('storage/' . $setting->value) }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No Logo</div>
                                                    @endif
                                                </div>
                                                <input type="file" name="{{ $setting->key }}" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                                            </div>
                                        @else
                                            <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Hero Section -->
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Bagian Hero (Halaman Utama)</h3>
                            <div class="space-y-6">
                                @foreach($settings->whereIn('key', ['hero_title', 'hero_subtitle', 'hero_image']) as $setting)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ $setting->display_name }}</label>
                                        @if($setting->type === 'image')
                                            <div class="flex items-start space-x-4">
                                                <div class="w-32 h-20 bg-gray-100 rounded-lg overflow-hidden border">
                                                    @if($setting->value)
                                                        <img src="{{ str_starts_with($setting->value, 'http') ? $setting->value : asset('storage/' . $setting->value) }}" class="w-full h-full object-cover">
                                                    @endif
                                                </div>
                                                <input type="file" name="{{ $setting->key }}" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                                            </div>
                                        @elseif($setting->type === 'textarea')
                                            <textarea name="{{ $setting->key }}" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">{{ $setting->value }}</textarea>
                                        @else
                                            <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- About Section -->
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Bagian Tentang Kami</h3>
                            <div class="space-y-6">
                                @foreach($settings->whereIn('key', ['about_title', 'about_description', 'about_image_1', 'about_image_2', 'about_image_3']) as $setting)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ $setting->display_name }}</label>
                                        @if($setting->type === 'image')
                                            <div class="flex items-start space-x-4">
                                                <div class="w-32 h-20 bg-gray-100 rounded-lg overflow-hidden border">
                                                    @if($setting->value)
                                                        <img src="{{ str_starts_with($setting->value, 'http') ? $setting->value : asset('storage/' . $setting->value) }}" class="w-full h-full object-cover">
                                                    @endif
                                                </div>
                                                <input type="file" name="{{ $setting->key }}" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                                            </div>
                                        @elseif($setting->type === 'textarea')
                                            <textarea name="{{ $setting->key }}" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">{{ $setting->value }}</textarea>
                                        @else
                                            <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Footer & Contact Section -->
                        <div class="pb-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Bagian Footer & Kontak</h3>
                            <div class="space-y-6">
                                @foreach($settings->whereIn('key', ['site_footer_description', 'site_address', 'site_email1', 'site_email2', 'site_facebook', 'site_instagram']) as $setting)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ $setting->display_name }}</label>
                                        @if($setting->type === 'textarea')
                                            <textarea name="{{ $setting->key }}" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">{{ $setting->value }}</textarea>
                                        @else
                                            <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex justify-end pt-6 border-t">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-8 rounded-full shadow-lg shadow-green-200 transition duration-300">
                                Simpan Semua Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Tour Travel'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800">✕</button>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800">
                        <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="ml-auto text-red-600 hover:text-red-800">✕</button>
                    </div>
                </div>
            @endif

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-sm">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @yield('content')
                {{ $slot ?? '' }}
            </main>

            <!-- Footer -->
            <footer class="bg-gray-900 border-t border-gray-800 pt-16 pb-8 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-12 md:gap-8 mb-12">
                        <div class="md:col-span-1">
                            <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                                <span class="text-2xl font-black text-white">Tour<span class="text-indigo-400">Travel</span></span>
                            </a>
                            <p class="text-gray-400 text-sm leading-relaxed mb-6">
                                Khám phá thế giới với những trải nghiệm tuyệt vời nhất cùng dịch vụ du lịch hàng đầu của chúng tôi.
                            </p>
                            <div class="flex items-center gap-4">
                                <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-indigo-600 hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                                </a>
                                <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-indigo-600 hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                                </a>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-white font-bold mb-4 uppercase text-sm tracking-wider">Về chúng tôi</h3>
                            <ul class="space-y-3">
                                <li><a href="#" class="text-gray-400 hover:text-indigo-400 text-sm transition-colors block">Giới thiệu công ty</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-indigo-400 text-sm transition-colors block">Tuyển dụng</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-indigo-400 text-sm transition-colors block">Điều khoản sử dụng</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-indigo-400 text-sm transition-colors block">Chính sách bảo mật</a></li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-white font-bold mb-4 uppercase text-sm tracking-wider">Sản phẩm & Dịch vụ</h3>
                            <ul class="space-y-3">
                                <li><a href="{{ route('tours.index') }}" class="text-gray-400 hover:text-indigo-400 text-sm transition-colors block">Khám phá Tour</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-indigo-400 text-sm transition-colors block">Tour Khuyến mãi</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-indigo-400 text-sm transition-colors block">Blog Du lịch</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-indigo-400 text-sm transition-colors block">Đánh giá khách hàng</a></li>
                            </ul>
                        </div>

                        <div>
                            <h3 class="text-white font-bold mb-4 uppercase text-sm tracking-wider">Hỗ trợ khách hàng</h3>
                            <ul class="space-y-3">
                                <li class="text-gray-400 text-sm flex gap-3"><span class="text-indigo-500">📍</span> 123 Đường Du Lịch, Quận 1, TP. HCM</li>
                                <li class="text-gray-400 text-sm flex gap-3"><span class="text-indigo-500">📞</span> 1900 1234 (8:00 - 22:00)</li>
                                <li class="text-gray-400 text-sm flex gap-3"><span class="text-indigo-500">✉️</span> support@tourtravel.com</li>
                            </ul>
                        </div>
                    </div>

                    <div class="border-t border-gray-800 pt-8 pb-6 flex flex-col md:flex-row justify-between items-center gap-4">
                        <p class="text-gray-500 text-sm text-center md:text-left">
                            &copy; {{ date('Y') }} TourTravel. Tất cả quyền được bảo lưu.
                        </p>
                        <div class="flex gap-4">
                            <span class="text-gray-600 text-sm">Chấp nhận thanh toán:</span>
                            <div class="flex gap-2 text-xl grayscale opacity-50">💳 💰 📱</div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        @stack('scripts')
    </body>
</html>

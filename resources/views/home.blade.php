@extends('layouts.app')

@section('title', 'Trang chủ - TourTravel')

@push('styles')
<style>
    .hero-section {
        background: url('{{ Storage::url('banners/hero.png') }}') center center/cover no-repeat;
        padding: 5rem 0 4rem;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.4); /* overlay để dễ đọc text */
        z-index: 0;
    }
    .tour-card {
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border: 1px solid #f1f5f9;
    }
    .tour-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .tour-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .tour-card:hover img { transform: scale(1.05); }
    .tour-img-wrapper { overflow: hidden; position: relative; }
    .category-chip {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1.25rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
        border: 2px solid;
        transition: all 0.2s;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }
    .category-chip:hover { transform: translateY(-1px); }
    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endpush

@section('content')
    {{-- Hero --}}
    <section class="hero-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-6">
                    Khám phá Thế giới<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">
                        Cùng Tour Travel
                    </span>
                </h1>
                <p class="text-lg text-gray-300 max-w-2xl mx-auto mb-8">
                    Trải nghiệm những chuyến đi tuyệt vời với dịch vụ chuyên nghiệp, giá cả hợp lý và hàng trăm điểm đến hấp dẫn.
                </p>

            </div>
        </div>
    </section>

    {{-- Search Bar (Moved completely out of Hero image to prevent overlapping) --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-10">
        <form action="{{ route('tours.index') }}" method="GET">
            <div class="flex flex-col md:flex-row bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="flex-1 flex items-center p-4 md:p-5 border-b md:border-b-0 md:border-r border-gray-100 bg-white">
                    <span class="text-gray-400 text-xl mr-3">📍</span>
                    <input type="text" name="search"
                           placeholder="Bạn muốn đi đâu?"
                           class="w-full text-gray-900 text-base font-medium border-none outline-none bg-transparent placeholder-gray-400 focus:ring-0">
                </div>
                <div class="flex-1 flex items-center p-4 md:p-5 border-b md:border-b-0 md:border-r border-gray-100 bg-white">
                    <span class="text-gray-400 text-xl mr-3">🏷️</span>
                    <select name="category" class="w-full text-gray-900 text-base font-medium border-none outline-none bg-transparent cursor-pointer focus:ring-0">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="p-3 bg-white flex items-center justify-center">
                    <button type="submit" class="w-full md:w-auto px-10 py-3.5 rounded-xl bg-indigo-600 text-white font-bold text-base hover:bg-indigo-700 transition duration-200">
                        🔍 Tìm kiếm
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Stats --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
        <div class="bg-white rounded-2xl shadow-xl p-6 flex flex-col md:flex-row justify-around items-center border border-gray-100 gap-6">
            <div class="text-center">
                <p class="text-3xl font-black text-indigo-600">{{ $latestTours->count() }}+</p>
                <p class="text-sm text-gray-500 mt-1 font-medium">Tour Nổi Bật</p>
            </div>
            <div class="hidden md:block w-px h-12 bg-gray-200"></div>
            <div class="text-center">
                <p class="text-3xl font-black text-indigo-600">{{ $categories->count() }}</p>
                <p class="text-sm text-gray-500 mt-1 font-medium">Danh Mục Tour</p>
            </div>
            <div class="hidden md:block w-px h-12 bg-gray-200"></div>
            <div class="text-center">
                <p class="text-3xl font-black text-indigo-600">100%</p>
                <p class="text-sm text-gray-500 mt-1 font-medium">Khách Hài Lòng</p>
            </div>
        </div>
    </div>

    {{-- Categories --}}
    @if($categories->count())
    <section class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl font-bold text-gray-900">Danh mục Tour</h2>
                <a href="{{ route('tours.index') }}" class="text-sm text-indigo-600 font-medium hover:underline">Xem tất cả →</a>
            </div>
            <div class="flex overflow-x-auto pb-4 gap-3 hide-scrollbar">
                <a href="{{ route('tours.index') }}"
                   class="category-chip shrink-0 {{ !request('category') ? 'bg-indigo-600 text-white border-indigo-600' : 'text-indigo-600 border-indigo-200 hover:border-indigo-400' }}">
                    🌍 Tất cả
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('tours.index', ['category' => $cat->id]) }}"
                       class="category-chip shrink-0 text-gray-700 border-gray-200 hover:border-indigo-400 hover:text-indigo-700 bg-gray-50">
                        {{ $cat->name }}
                        <span class="text-gray-400 text-xs ml-1">({{ $cat->tours_count }})</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Latest Tours --}}
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">🌟 Tour Mới Nhất</h2>
                    <p class="text-gray-500 text-sm mt-1">Cập nhật những tour mới nhất từ chúng tôi</p>
                </div>
                <a href="{{ route('tours.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:border-indigo-400 hover:text-indigo-700 transition-colors">
                    Xem tất cả
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($latestTours as $tour)
                    <a href="{{ route('tours.show', $tour) }}" class="tour-card block bg-white shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 group">
                        <div class="tour-img-wrapper">
                            @if($tour->image)
                                <img src="{{ Storage::url($tour->image) }}" alt="{{ $tour->name }}">
                            @else
                                <div style="height:200px;background:linear-gradient(135deg,#667eea,#764ba2);display:flex;align-items:center;justify-content:center;">
                                    <span style="font-size:3rem;">🏖️</span>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 px-2.5 py-1 bg-white/90 backdrop-blur text-xs font-semibold text-indigo-700 rounded-lg">
                                {{ $tour->category->name ?? '' }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-gray-900 mb-2 text-base leading-snug">{{ $tour->name }}</h3>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ Str::limit($tour->description, 90) }}</p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-lg font-black text-indigo-600">{{ number_format($tour->price, 0, ',', '.') }}đ</p>
                                    <p class="text-xs text-gray-400 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $tour->duration }} ngày
                                        @if($tour->reviews->count())
                                        <span class="text-amber-500 font-bold ml-1">★ {{ number_format($tour->reviews->avg('rating'), 1) }}</span>
                                        @endif
                                    </p>
                                </div>
                                <span class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-xl group-hover:bg-indigo-700 transition-colors">
                                    Xem chi tiết
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-3 text-center py-12 text-gray-400">Chưa có tour nào</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Tours theo Category --}}
    @foreach($toursByCategory as $cat)
        @if($cat->tours->count())
        <section class="py-12 {{ $loop->even ? 'bg-white' : 'bg-gray-50' }}">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $cat->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $cat->description ?? '' }}</p>
                    </div>
                    <a href="{{ route('tours.index', ['category' => $cat->id]) }}"
                       class="text-sm text-indigo-600 font-medium hover:underline">Xem thêm →</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach($cat->tours as $tour)
                        <a href="{{ route('tours.show', $tour) }}" class="tour-card block bg-white shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300 group">
                            <div class="tour-img-wrapper">
                                @if($tour->image)
                                    <img src="{{ Storage::url($tour->image) }}" alt="{{ $tour->name }}">
                                @else
                                    <div style="height:200px;background:linear-gradient(135deg,#f093fb,#f5576c);display:flex;align-items:center;justify-content:center;">
                                        <span style="font-size:3rem;">🗺️</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-gray-900 mb-1 text-sm">{{ $tour->name }}</h3>
                                <div class="flex items-center justify-between mt-3">
                                    <p class="font-black text-indigo-600 text-base">{{ number_format($tour->price, 0, ',', '.') }}đ</p>
                                    <span class="px-3 py-1.5 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-lg group-hover:bg-indigo-100 transition-colors">
                                        Chi tiết →
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    @endforeach

    {{-- CTA --}}
    <section class="py-16 bg-gradient-to-br from-indigo-600 to-purple-700">
        <div class="max-w-3xl mx-auto text-center px-4">
            <h2 class="text-3xl font-black text-white mb-4">Sẵn sàng khám phá?</h2>
            <p class="text-indigo-200 mb-8">Đặt tour ngay hôm nay và nhận ưu đãi đặc biệt từ chúng tôi!</p>
            <a href="{{ route('tours.index') }}"
               class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-indigo-700 font-bold text-base rounded-2xl hover:shadow-xl hover:scale-105 transition-all">
                🌍 Khám phá ngay
            </a>
        </div>
    </section>
@endsection
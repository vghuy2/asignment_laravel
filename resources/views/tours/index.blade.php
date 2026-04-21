@extends('layouts.app')

@section('title', 'Khám phá Tour - TourTravel')

@push('styles')
<style>
    .tour-card {
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border: 1px solid #f1f5f9;
    }
    .tour-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
    .tour-card img { width:100%; height:180px; object-fit:cover; transition: transform 0.4s; }
    .tour-card:hover img { transform: scale(1.05); }
    .img-wrapper { overflow: hidden; position: relative; }
    .filter-card { background:#fff; border-radius:16px; border:1px solid #e2e8f0; padding:1.25rem; }
    .price-input { width:100%; padding:0.5rem 0.75rem; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.875rem; outline:none; }
    .price-input:focus { border-color:#6366f1; }
</style>
@endpush

@section('content')
    <div class="bg-white border-b border-gray-100 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Trang chủ</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Khám phá Tour</span>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-6">

            {{-- Mobile Filter Toggle --}}
            <div class="lg:hidden mb-4">
                <button type="button" onclick="document.getElementById('sidebarFilter').classList.toggle('hidden')" class="w-full py-3 bg-white border border-gray-200 rounded-xl text-gray-700 font-bold flex items-center justify-center gap-2 shadow-sm">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Hiển thị bộ lọc
                </button>
            </div>

            {{-- Sidebar Filter --}}
            <aside id="sidebarFilter" class="hidden lg:block lg:w-72 flex-shrink-0">
                <form method="GET" action="{{ route('tours.index') }}" id="filterForm">
                    <div class="filter-card mb-4">
                        <h3 class="font-bold text-gray-900 mb-3 text-sm">🔍 Tìm kiếm</h3>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Nhập tên tour..."
                               class="price-input">
                    </div>

                    <div class="filter-card mb-4">
                        <h3 class="font-bold text-gray-900 mb-3 text-sm">📂 Danh mục</h3>
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="category" value=""
                                       {{ !request('category') ? 'checked' : '' }}
                                       class="accent-indigo-600">
                                <span class="text-sm text-gray-700">Tất cả danh mục</span>
                            </label>
                            @foreach($categories as $cat)
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="category" value="{{ $cat->id }}"
                                           {{ request('category') == $cat->id ? 'checked' : '' }}
                                           class="accent-indigo-600">
                                    <span class="text-sm text-gray-700">{{ $cat->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="filter-card mb-4">
                        <h3 class="font-bold text-gray-900 mb-3 text-sm">💰 Khoảng giá</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-xs text-gray-500 mb-1 block">Giá từ</label>
                                <input type="number" name="min_price" value="{{ request('min_price') }}"
                                       placeholder="0" min="0" class="price-input">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 mb-1 block">Giá đến</label>
                                <input type="number" name="max_price" value="{{ request('max_price') }}"
                                       placeholder="Không giới hạn" min="0" class="price-input">
                            </div>
                        </div>
                    </div>

                    <div class="filter-card mb-4">
                        <h3 class="font-bold text-gray-900 mb-3 text-sm">🔢 Sắp xếp</h3>
                        <select name="sort" class="price-input">
                            <option value="latest" {{ request('sort','latest') === 'latest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                            <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Theo tên A-Z</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                        Áp dụng bộ lọc
                    </button>
                    @if(request()->hasAny(['search','category','min_price','max_price','sort']))
                        <a href="{{ route('tours.index') }}"
                           class="w-full mt-2 py-2 text-center text-sm text-gray-500 hover:text-red-600 block">
                            ✕ Xóa bộ lọc
                        </a>
                    @endif
                </form>
            </aside>

            {{-- Tours Grid --}}
            <main class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">Tất cả Tour</h1>
                        <p class="text-sm text-gray-500">{{ $tours->total() }} tour được tìm thấy</p>
                    </div>
                </div>

                @if($tours->isEmpty())
                    <div class="text-center py-20">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-gray-500 font-medium">Không tìm thấy tour nào phù hợp</p>
                        <a href="{{ route('tours.index') }}" class="mt-3 inline-block text-indigo-600 text-sm hover:underline">Xem tất cả tour</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach($tours as $tour)
                            <a href="{{ route('tours.show', $tour) }}" class="tour-card block bg-white shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 group">
                                <div class="img-wrapper">
                                    @if($tour->image)
                                        <img src="{{ Storage::url($tour->image) }}" alt="{{ $tour->name }}">
                                    @else
                                        <div style="height:180px;background:linear-gradient(135deg,{{ ['#667eea,#764ba2','#f093fb,#f5576c','#4facfe,#00f2fe','#43e97b,#38f9d7','#fa709a,#fee140'][($tour->id - 1) % 5] }});display:flex;align-items:center;justify-content:center;">
                                            <span style="font-size:2.5rem;">🏖️</span>
                                        </div>
                                    @endif
                                    <div class="absolute top-3 left-3">
                                        <span class="px-2.5 py-1 bg-white/90 backdrop-blur text-xs font-semibold text-indigo-700 rounded-lg shadow">
                                            {{ $tour->category->name ?? '' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-gray-900 text-sm mb-1.5 line-clamp-1">{{ $tour->name }}</h3>
                                    <p class="text-gray-500 text-xs mb-3 line-clamp-2">{{ $tour->description }}</p>
                                    <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $tour->duration }} ngày
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="font-black text-indigo-600 text-base">{{ number_format($tour->price, 0, ',', '.') }}đ</p>
                                        <span class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-lg group-hover:bg-indigo-700 transition-colors">
                                            Chi tiết
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-8">{{ $tours->links() }}</div>
                @endif
            </main>
        </div>
    </div>
@endsection

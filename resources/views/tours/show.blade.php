@extends('layouts.app')

@section('title', $tour->name . ' - TourTravel')

@section('content')
    <div class="bg-white border-b border-gray-100 py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-sm text-gray-500 flex gap-2">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('tours.index') }}" class="hover:text-indigo-600">Tour</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">{{ Str::limit($tour->name, 40) }}</span>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left: Tour Detail --}}
            <div class="lg:col-span-2">
                {{-- Main Image --}}
                <div class="rounded-2xl overflow-hidden mb-6 bg-gray-100" style="height:350px;">
                    @if($tour->image)
                        <img src="{{ Storage::url($tour->image) }}" alt="{{ $tour->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center"
                             style="background:linear-gradient(135deg,#667eea,#764ba2)">
                            <span style="font-size:5rem;">🏖️</span>
                        </div>
                    @endif
                </div>

                {{-- Title & Category --}}
                <div class="mb-5">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 text-sm font-semibold rounded-full">
                            {{ $tour->category->name ?? '' }}
                        </span>
                    </div>
                    <h1 class="text-3xl font-black text-gray-900 mb-2">{{ $tour->name }}</h1>
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $tour->duration }} ngày {{ $tour->duration - 1 }} đêm
                        </span>
                        <span class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            {{ $tour->bookings->count() }} lượt đặt
                        </span>
                        @if($tour->reviews->count())
                        <span class="flex items-center gap-1 text-amber-500 font-medium">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            {{ number_format($tour->reviews->avg('rating'), 1) }} ({{ $tour->reviews->count() }} đánh giá)
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Description --}}
                <div class="bg-white border border-gray-100 rounded-2xl p-6 mb-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">📋 Mô tả tour</h2>
                    <div class="text-gray-600 leading-relaxed whitespace-pre-line text-sm">{{ $tour->description }}</div>
                </div>

                {{-- Tour Info --}}
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-indigo-50 rounded-xl p-4 text-center">
                        <p class="text-2xl mb-1">⏱️</p>
                        <p class="font-bold text-gray-900 text-lg">{{ $tour->duration }}</p>
                        <p class="text-xs text-gray-500">ngày khám phá</p>
                    </div>
                    <div class="bg-green-50 rounded-xl p-4 text-center">
                        <p class="text-2xl mb-1">👥</p>
                        <p class="font-bold text-gray-900 text-lg">{{ $tour->bookings->count() }}</p>
                        <p class="text-xs text-gray-500">lượt đặt tour</p>
                    </div>
                </div>

                {{-- Reviews Section --}}
                <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm mb-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        ⭐ Đánh giá & Bình luận ({{ $tour->reviews->count() }})
                    </h2>

                    {{-- Form đánh giá --}}
                    @auth
                        @if ($tour->bookings()->where('user_id', auth()->id())->exists())
                            <form action="{{ route('reviews.store', $tour) }}" method="POST" class="mb-8 border-b border-gray-100 pb-6">
                                @csrf
                                <div class="mb-4">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Điểm đánh giá</label>
                                    <div class="flex gap-4">
                                        @for ($i = 5; $i >= 1; $i--)
                                            <label class="cursor-pointer flex items-center gap-1 group">
                                                <input type="radio" name="rating" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }} class="w-4 h-4 text-amber-500 focus:ring-amber-500">
                                                <span class="text-gray-700 font-medium group-hover:text-amber-500">{{ $i }} ⭐</span>
                                            </label>
                                        @endfor
                                    </div>
                                    @error('rating') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Bình luận của bạn</label>
                                    <textarea name="comment" rows="3" placeholder="Chia sẻ trải nghiệm của bạn về tour này..." class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 outline-none"></textarea>
                                </div>
                                <button type="submit" class="px-5 py-2.5 bg-amber-500 text-white font-bold text-sm rounded-xl hover:bg-amber-600 transition-colors shadow-sm">
                                    Gửi đánh giá
                                </button>
                            </form>
                        @else
                            <div class="mb-6 p-4 bg-amber-50 border border-amber-100 text-amber-800 rounded-xl text-sm">
                                Khách hàng cần phải đặt tour này trước khi có thể chia sẻ đánh giá.
                            </div>
                        @endif
                    @else
                        <div class="mb-6 p-4 bg-gray-50 rounded-xl text-sm text-gray-600">
                            Vui lòng <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">đăng nhập</a> để để lại đánh giá của bạn.
                        </div>
                    @endauth

                    {{-- Danh sách reviews --}}
                    <div class="space-y-5">
                        @forelse($tour->reviews as $review)
                            <div class="flex gap-4">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold flex-shrink-0">
                                    {{ Str::upper(substr($review->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-bold text-gray-900 text-sm">{{ $review->user->name }}</span>
                                        <span class="text-xs text-gray-400">• {{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="flex text-amber-400 mb-2">
                                        @for ($i = 0; $i < $review->rating; $i++)
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <p class="text-gray-600 text-sm leading-relaxed">{{ $review->comment }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm italic">Chưa có bình luận nào cho tour này.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Right: Booking Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm sticky top-20">
                    <div class="text-3xl font-black text-indigo-600 mb-1">
                        {{ number_format($tour->price, 0, ',', '.') }}đ
                    </div>
                    <p class="text-sm text-gray-500 mb-5">/ người / tour</p>

                    @auth
                        <form action="{{ route('bookings.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="tour_id" value="{{ $tour->id }}">

                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Số người tham gia</label>
                                <input type="number" name="number_of_people" id="numPeople"
                                       min="1" max="20" value="{{ old('number_of_people', 1) }}"
                                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                                       oninput="calcTotal()">
                                @error('number_of_people')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 rounded-xl p-4 mb-5">
                                <div class="flex justify-between text-sm text-gray-600 mb-2">
                                    <span>Giá mỗi người</span>
                                    <span>{{ number_format($tour->price, 0, ',', '.') }}đ</span>
                                </div>
                                <div class="flex justify-between font-bold text-gray-900 text-base border-t border-gray-200 pt-2">
                                    <span>Tổng cộng</span>
                                    <span id="totalPrice" class="text-indigo-600">{{ number_format($tour->price, 0, ',', '.') }}đ</span>
                                </div>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 bg-indigo-600 text-white font-bold text-sm rounded-xl hover:bg-indigo-700 transition-colors shadow-md">
                                🎯 Đặt tour ngay
                            </button>
                        </form>
                    @else
                        <div class="text-center py-4">
                            <p class="text-sm text-gray-500 mb-4">Đăng nhập để đặt tour</p>
                            <a href="{{ route('login') }}"
                               class="w-full inline-block py-3 bg-indigo-600 text-white font-bold text-sm rounded-xl hover:bg-indigo-700 transition-colors text-center">
                                Đăng nhập để đặt tour
                            </a>
                            <a href="{{ route('register') }}"
                               class="w-full inline-block py-2.5 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:border-indigo-400 transition-colors text-center mt-2">
                                Tạo tài khoản mới
                            </a>
                        </div>
                    @endauth

                    <div class="mt-5 pt-5 border-t border-gray-100 space-y-2">
                        <p class="text-xs text-gray-500 flex items-center gap-2">✅ Đặt ngay, thanh toán sau</p>
                        <p class="text-xs text-gray-500 flex items-center gap-2">✅ Hỗ trợ 24/7</p>
                        <p class="text-xs text-gray-500 flex items-center gap-2">✅ Hoàn tiền khi hủy</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Tours --}}
        @if($relatedTours->count())
        <div class="mt-12">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Tour liên quan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($relatedTours as $rel)
                    <a href="{{ route('tours.show', $rel) }}"
                       class="bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all group">
                        <div style="height:140px;overflow:hidden;">
                            @if($rel->image)
                                <img src="{{ Storage::url($rel->image) }}" alt="{{ $rel->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center"
                                     style="background:linear-gradient(135deg,#a8edea,#fed6e3)">
                                    <span style="font-size:2.5rem;">🗺️</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="font-bold text-gray-800 text-sm line-clamp-1">{{ $rel->name }}</p>
                            <p class="text-indigo-600 font-black text-sm mt-1">{{ number_format($rel->price, 0, ',', '.') }}đ</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    const pricePerPerson = {{ $tour->price }};
    function calcTotal() {
        const num = parseInt(document.getElementById('numPeople').value) || 1;
        const total = pricePerPerson * num;
        document.getElementById('totalPrice').textContent = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
    }
</script>
@endpush

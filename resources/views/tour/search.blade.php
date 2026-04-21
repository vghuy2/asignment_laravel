@extends('layouts.app')

@section('title', 'Tìm kiếm - Tour Travel')

@section('content')
    @php $tours = collect($tours); @endphp
    <section class="py-5">
        <div class="container">
            <div class="section-title">
                <h2>Kết quả tìm kiếm</h2>
                <p>Tìm thấy <strong>{{ $tours->count() }}</strong> tour cho từ khóa "<strong>{{ $query }}</strong>"</p>
            </div>

            <div class="row">
                @forelse($tours as $tour)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100">
                            @if($tour->image)
                                <img src="{{ $tour->image }}" class="card-img-top" alt="{{ $tour->name }}">
                            @else
                                <img src="https://via.placeholder.com/400x250/007bff/ffffff?text=No+Image" class="card-img-top"
                                    alt="No Image">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $tour->name }}</h5>
                                <p class="card-text flex-grow-1">{{ Str::limit($tour->description, 100) }}</p>
                                <div class="mt-auto">
                                    <p class="text-primary fw-bold mb-2">{{ number_format($tour->price, 0, ',', '.') }} VND</p>
                                    <p class="text-muted mb-3">⏱️ {{ $tour->duration }} ngày</p>
                                    <a href="{{ route('tour.detail', $tour->id) }}" class="btn btn-primary w-100">Xem Chi
                                        Tiết</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-warning">
                            <h4>🔍 Không tìm thấy tour nào</h4>
                            <p>Không có tour nào phù hợp với từ khóa "<strong>{{ $query }}</strong>". Hãy thử từ khóa khác hoặc
                                quay lại trang chủ.</p>
                            <a href="{{ route('home') }}" class="btn btn-primary me-2">Về Trang Chủ</a>
                            <a href="{{ route('contact') }}" class="btn btn-outline-primary">Liên Hệ Tư Vấn</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
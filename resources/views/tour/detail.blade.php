@extends('layouts.app')

@section('title', $tour->name . ' - Tour Travel')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    @if($tour->image)
                        <img src="{{ $tour->image }}" class="img-fluid tour-detail-img mb-4" alt="{{ $tour->name }}">
                    @else
                        <img src="https://via.placeholder.com/800x400/007bff/ffffff?text=No+Image"
                            class="img-fluid tour-detail-img mb-4" alt="No Image">
                    @endif
                    <h1 class="mb-3">{{ $tour->name }}</h1>
                    <p class="text-muted mb-4">📍 Danh mục: <span
                            class="badge bg-primary">{{ $tour->category ? $tour->category->name : 'Không có' }}</span></p>
                    <div class="mb-4">
                        <h3>Mô tả chi tiết</h3>
                        <p class="lead">{{ $tour->description }}</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="tour-info sticky-top">
                        <h4 class="mb-4">Thông tin tour</h4>
                        <div class="mb-3">
                            <strong>💰 Giá:</strong>
                            <span class="h4 text-primary ms-2">{{ number_format($tour->price, 0, ',', '.') }} VND</span>
                        </div>
                        <div class="mb-3">
                            <strong>⏱️ Thời gian:</strong>
                            <span class="ms-2">{{ $tour->duration }} ngày</span>
                        </div>
                        <div class="mb-4">
                            <strong>🏷️ Danh mục:</strong>
                            <span class="ms-2">{{ $tour->category ? $tour->category->name : 'Không có' }}</span>
                        </div>
                        <a href="#" class="btn btn-success btn-lg w-100">📞 Đặt Tour Ngay</a>
                        <p class="text-muted mt-3 small">* Giá có thể thay đổi tùy thời điểm. Liên hệ để nhận báo giá chính
                            xác.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
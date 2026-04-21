@extends('layouts.app')

@section('title', 'Booking của tôi - TourTravel')

@push('styles')
<style>
    .status-pill { padding:0.3rem 0.875rem; border-radius:9999px; font-size:0.75rem; font-weight:600; }
    .status-pending    { background:#fef3c7; color:#92400e; }
    .status-confirmed  { background:#dbeafe; color:#1e40af; }
    .status-delivering { background:#e0f2fe; color:#075985; }
    .status-completed  { background:#dcfce7; color:#166534; }
    .status-cancelled  { background:#fee2e2; color:#991b1b; }
</style>
@endpush

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-black text-gray-900">📋 Booking của tôi</h1>
                <p class="text-gray-500 text-sm mt-1">Lịch sử đặt tour của bạn</p>
            </div>
            <a href="{{ route('tours.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                + Đặt tour mới
            </a>
        </div>

        @if($bookings->isEmpty())
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="text-gray-500 font-medium text-lg">Bạn chưa có booking nào</p>
                <p class="text-gray-400 text-sm mt-1 mb-6">Hãy khám phá và đặt tour ngay!</p>
                <a href="{{ route('tours.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors">
                    🌍 Khám phá Tour
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($bookings as $booking)
                    @php
                        $statusMap = [
                            'pending'    => ['label' => 'Chờ duyệt',      'pill' => 'status-pending'],
                            'confirmed'  => ['label' => 'Đã xác nhận',    'pill' => 'status-confirmed'],
                            'delivering' => ['label' => 'Đang thực hiện', 'pill' => 'status-delivering'],
                            'completed'  => ['label' => 'Hoàn thành',     'pill' => 'status-completed'],
                            'cancelled'  => ['label' => 'Đã hủy',         'pill' => 'status-cancelled'],
                        ];
                        $s = $statusMap[$booking->status] ?? ['label' => $booking->status, 'pill' => ''];
                    @endphp
                    <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                            {{-- Tour image --}}
                            <div class="flex-shrink-0 w-full sm:w-28 h-24 rounded-xl overflow-hidden bg-gray-100">
                                @if($booking->tour?->image)
                                    <img src="{{ Storage::url($booking->tour->image) }}"
                                         alt="{{ $booking->tour->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center"
                                         style="background:linear-gradient(135deg,#667eea,#764ba2)">
                                        <span class="text-3xl">🏖️</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Booking info --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-3 flex-wrap">
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-base">
                                            {{ $booking->tour->name ?? 'Tour đã bị xóa' }}
                                        </h3>
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            {{ $booking->tour?->category?->name ?? '' }} •
                                            {{ $booking->tour?->duration ?? 0 }} ngày
                                        </p>
                                    </div>
                                    <span class="status-pill {{ $s['pill'] }}">{{ $s['label'] }}</span>
                                </div>

                                <div class="grid grid-cols-3 gap-3 mt-3 text-sm">
                                    <div>
                                        <span class="text-gray-400 text-xs">Số người</span>
                                        <p class="font-semibold text-gray-900">{{ $booking->number_of_people }} người</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 text-xs">Tổng tiền</span>
                                        <p class="font-bold text-indigo-600">{{ number_format($booking->total_price, 0, ',', '.') }}đ</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 text-xs">Ngày đặt</span>
                                        <p class="font-semibold text-gray-900">{{ $booking->created_at->format('d/m/Y') }}</p>
                                    </div>
                                </div>

                                @if(in_array($booking->status, ['pending', 'confirmed']))
                                    <div class="mt-3 flex gap-2">
                                        <form action="{{ route('bookings.cancel', $booking) }}" method="POST"
                                              onsubmit="return confirm('Bạn có chắc muốn hủy booking này?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-4 py-1.5 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-lg hover:bg-red-100 transition-colors">
                                                Hủy booking
                                            </button>
                                        </form>
                                        @if($booking->tour)
                                            <a href="{{ route('tours.show', $booking->tour) }}"
                                               class="px-4 py-1.5 bg-gray-100 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                                Xem tour
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $bookings->links() }}</div>
        @endif
    </div>
@endsection

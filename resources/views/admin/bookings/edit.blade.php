<x-admin-layout>
    <x-slot name="pageTitle">Cập nhật trạng thái Booking</x-slot>

    @php
        $statuses = [
            'pending'    => ['label' => 'Chờ duyệt',      'desc' => 'Đơn vừa được tạo, chờ xác nhận', 'color' => '#f59e0b'],
            'confirmed'  => ['label' => 'Đã xác nhận',    'desc' => 'Đơn đã được duyệt thành công',    'color' => '#3b82f6'],
            'delivering' => ['label' => 'Đang thực hiện', 'desc' => 'Tour đang diễn ra',                'color' => '#06b6d4'],
            'completed'  => ['label' => 'Hoàn thành',     'desc' => 'Tour đã kết thúc thành công',     'color' => '#22c55e'],
            'cancelled'  => ['label' => 'Đã hủy',         'desc' => 'Đơn đã bị hủy bỏ',              'color' => '#ef4444'],
        ];
    @endphp

    <div class="max-w-2xl">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('admin.bookings.index') }}"
               class="p-2 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h2 class="text-lg font-bold text-gray-900">Xử lý Booking #{{ $booking->id }}</h2>
                <p class="text-sm text-gray-500">Cập nhật trạng thái đơn hàng</p>
            </div>
        </div>

        {{-- Booking Info --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">
            <h3 class="font-semibold text-gray-900 mb-3 text-sm">Thông tin booking</h3>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div>
                    <span class="text-gray-500">Khách hàng:</span>
                    <p class="font-medium text-gray-900">{{ $booking->user->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Email:</span>
                    <p class="font-medium text-gray-900">{{ $booking->user->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Tour:</span>
                    <p class="font-medium text-gray-900">{{ $booking->tour->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Số người:</span>
                    <p class="font-medium text-gray-900">{{ $booking->number_of_people }} người</p>
                </div>
                <div>
                    <span class="text-gray-500">Tổng tiền:</span>
                    <p class="font-bold text-indigo-600 text-base">{{ number_format($booking->total_price, 0, ',', '.') }}đ</p>
                </div>
                <div>
                    <span class="text-gray-500">Ngày đặt:</span>
                    <p class="font-medium text-gray-900">{{ $booking->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- Status Form --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-900 mb-3 text-sm">Cập nhật trạng thái</h3>
            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-2 mb-5">
                    @foreach($statuses as $key => $status)
                        @php
                            $isDisabled = ($booking->status !== 'pending' && $key === 'pending');
                        @endphp
                        <label class="flex items-center gap-3 p-3.5 border-2 rounded-xl transition-all
                                      {{ old('status', $booking->status) === $key ? 'border-indigo-400 bg-indigo-50' : 'border-gray-100' }}
                                      {{ $isDisabled ? 'opacity-50 cursor-not-allowed bg-gray-50' : 'cursor-pointer hover:border-gray-200' }}">
                            <input type="radio" name="status" value="{{ $key }}"
                                   {{ old('status', $booking->status) === $key ? 'checked' : '' }}
                                   {{ $isDisabled ? 'disabled' : '' }}
                                   class="accent-indigo-600">
                            <div class="w-3 h-3 rounded-full flex-shrink-0" style="background: {{ $isDisabled ? '#cbd5e1' : $status['color'] }}"></div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">{{ $status['label'] }}</p>
                                <p class="text-xs text-gray-500">{{ $status['desc'] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('status')<p class="mb-3 text-xs text-red-600">{{ $message }}</p>@enderror

                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                        Cập nhật trạng thái
                    </button>
                    <a href="{{ route('admin.bookings.index') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>

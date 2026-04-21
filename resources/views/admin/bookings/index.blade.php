<x-admin-layout>
    <x-slot name="pageTitle">Quản lý Booking</x-slot>

    @php
        $statusLabels = [
            'pending'    => ['label' => 'Chờ duyệt',      'class' => 'badge-pending'],
            'confirmed'  => ['label' => 'Đã xác nhận',    'class' => 'badge-confirmed'],
            'delivering' => ['label' => 'Đang thực hiện', 'class' => 'badge-delivering'],
            'completed'  => ['label' => 'Hoàn thành',     'class' => 'badge-completed'],
            'cancelled'  => ['label' => 'Đã hủy',         'class' => 'badge-cancelled'],
        ];
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="text-lg font-bold text-gray-900">Danh sách Booking</h2>
            <p class="text-sm text-gray-500">Quản lý tất cả đơn đặt tour</p>
        </div>
        <form method="GET" class="flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Tìm khách hàng hoặc tour..."
                   class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                <option value="">Tất cả trạng thái</option>
                @foreach($statusLabels as $key => $val)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $val['label'] }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200">Lọc</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 bg-red-50 text-red-700 text-sm font-medium rounded-lg hover:bg-red-100">Xóa lọc</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden admin-table">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-4 py-4 text-left">#</th>
                    <th class="px-4 py-4 text-left">Khách hàng</th>
                    <th class="px-4 py-4 text-left">Tour</th>
                    <th class="px-4 py-4 text-center">Số người</th>
                    <th class="px-4 py-4 text-right">Tổng tiền</th>
                    <th class="px-4 py-4 text-center">Trạng thái</th>
                    <th class="px-4 py-4 text-left">Ngày đặt</th>
                    <th class="px-4 py-4 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($bookings as $booking)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-gray-400 text-xs">#{{ $booking->id }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-900">{{ $booking->user->name ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-400">{{ $booking->user->email ?? '' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ Str::limit($booking->tour->name ?? 'N/A', 30) }}</p>
                        </td>
                        <td class="px-4 py-3 text-center text-gray-700">{{ $booking->number_of_people }} người</td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900">
                            {{ number_format($booking->total_price, 0, ',', '.') }}đ
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="status-badge {{ $statusLabels[$booking->status]['class'] ?? '' }}">
                                {{ $statusLabels[$booking->status]['label'] ?? $booking->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.bookings.edit', $booking) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-medium rounded-lg hover:bg-blue-100 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                                    Xử lý
                                </a>
                                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                      onsubmit="return confirm('Xóa booking #{{ $booking->id }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 text-xs font-medium rounded-lg hover:bg-red-100 transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-12 text-center text-gray-400">Chưa có booking nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
</x-admin-layout>

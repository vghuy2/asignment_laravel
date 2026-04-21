<x-admin-layout>
    <x-slot name="pageTitle">Quản lý Tour</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="text-lg font-bold text-gray-900">Danh sách Tour</h2>
            <p class="text-sm text-gray-500">Quản lý tất cả tour du lịch</p>
        </div>
        <div class="flex gap-2">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Tìm kiếm tour..."
                       class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none w-52">
                <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                    Tìm
                </button>
            </form>
            <a href="{{ route('admin.tours.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Thêm tour
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden admin-table">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="px-4 py-4 text-left">Ảnh</th>
                    <th class="px-4 py-4 text-left">Tên tour</th>
                    <th class="px-4 py-4 text-left">Danh mục</th>
                    <th class="px-4 py-4 text-right">Giá</th>
                    <th class="px-4 py-4 text-center">Số ngày</th>
                    <th class="px-4 py-4 text-center">Booking</th>
                    <th class="px-4 py-4 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($tours as $tour)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            @if($tour->image)
                                <img src="{{ Storage::url($tour->image) }}" alt="{{ $tour->name }}"
                                     class="w-14 h-10 object-cover rounded-lg">
                            @else
                                <div class="w-14 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-xs">N/A</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-900">{{ Str::limit($tour->name, 35) }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ Str::limit($tour->description, 50) }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 bg-indigo-50 text-indigo-700 text-xs font-medium rounded-lg">
                                {{ $tour->category->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900">
                            {{ number_format($tour->price, 0, ',', '.') }}đ
                        </td>
                        <td class="px-4 py-3 text-center text-gray-600">{{ $tour->duration }} ngày</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-50 text-green-700 font-bold text-xs">
                                {{ $tour->bookings_count ?? 0 }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.tours.edit', $tour) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-medium rounded-lg hover:bg-amber-100 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Sửa
                                </a>
                                <form action="{{ route('admin.tours.destroy', $tour) }}" method="POST"
                                      onsubmit="return confirm('Xóa tour \"{{ $tour->name }}\"?\n\nHành động này không thể hoàn tác!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-50 text-red-700 border border-red-200 text-xs font-medium rounded-lg hover:bg-red-100 transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            {{ request('search') ? 'Không tìm thấy tour nào' : 'Chưa có tour nào' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tours->links() }}</div>
</x-admin-layout>

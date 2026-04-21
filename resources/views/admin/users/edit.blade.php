<x-admin-layout>
    <x-slot name="pageTitle">Phân quyền Người dùng</x-slot>

    <div class="max-w-lg">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('admin.users.index') }}"
               class="p-2 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h2 class="text-lg font-bold text-gray-900">Phân quyền người dùng</h2>
                <p class="text-sm text-gray-500">{{ $user->name }} ({{ $user->email }})</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Chọn quyền</label>
                    <div class="space-y-3">
                        <label class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition-colors
                                      {{ old('role', $user->role) == 0 ? 'border-indigo-400 bg-indigo-50' : 'border-gray-100 hover:border-gray-200' }}">
                            <input type="radio" name="role" value="0"
                                   {{ old('role', $user->role) == 0 ? 'checked' : '' }}
                                   class="mt-0.5 accent-indigo-600">
                            <div>
                                <p class="font-semibold text-gray-900">👤 Người dùng thường</p>
                                <p class="text-xs text-gray-500 mt-0.5">Chỉ có thể xem và đặt tour</p>
                            </div>
                        </label>
                        <label class="flex items-start gap-3 p-4 border-2 rounded-xl cursor-pointer transition-colors
                                      {{ old('role', $user->role) == 1 ? 'border-indigo-400 bg-indigo-50' : 'border-gray-100 hover:border-gray-200' }}">
                            <input type="radio" name="role" value="1"
                                   {{ old('role', $user->role) == 1 ? 'checked' : '' }}
                                   class="mt-0.5 accent-indigo-600">
                            <div>
                                <p class="font-semibold text-gray-900">👑 Quản trị viên</p>
                                <p class="text-xs text-gray-500 mt-0.5">Toàn quyền truy cập Admin Panel</p>
                            </div>
                        </label>
                    </div>
                    @error('role')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                        Lưu phân quyền
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>

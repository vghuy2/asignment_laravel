<x-admin-layout>
    <x-slot name="pageTitle">Sửa Tour</x-slot>

    <div class="max-w-3xl">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('admin.tours.index') }}"
               class="p-2 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h2 class="text-lg font-bold text-gray-900">Sửa tour</h2>
                <p class="text-sm text-gray-500">Chỉnh sửa: <strong>{{ $tour->name }}</strong></p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('admin.tours.update', $tour) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Tên tour --}}
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Tên tour <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $tour->name) }}"
                               class="w-full px-4 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition
                                      {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}"
                               placeholder="VD: Tour Phú Quốc 4N3Đ">
                        @error('name')<p class="mt-1.5 text-xs text-red-600">⚠ {{ $message }}</p>@enderror
                    </div>

                    {{-- Danh mục --}}
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Danh mục <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id" name="category_id"
                                class="w-full px-4 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition
                                       {{ $errors->has('category_id') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $tour->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="mt-1.5 text-xs text-red-600">⚠ {{ $message }}</p>@enderror
                    </div>

                    {{-- Giá --}}
                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Giá (VNĐ) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="price" name="price" value="{{ old('price', $tour->price) }}" min="0" step="1000"
                               class="w-full px-4 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition
                                      {{ $errors->has('price') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                        @error('price')<p class="mt-1.5 text-xs text-red-600">⚠ {{ $message }}</p>@enderror
                    </div>

                    {{-- Số ngày --}}
                    <div>
                        <label for="duration" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Số ngày <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="duration" name="duration" value="{{ old('duration', $tour->duration) }}" min="1"
                               class="w-full px-4 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition
                                      {{ $errors->has('duration') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                        @error('duration')<p class="mt-1.5 text-xs text-red-600">⚠ {{ $message }}</p>@enderror
                    </div>

                    {{-- Ảnh --}}
                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Ảnh tour
                            <span class="text-gray-400 font-normal">(jpg, jpeg, png, tối đa 2MB)</span>
                        </label>
                        @if($tour->image)
                            <div class="mb-2 flex items-center gap-3">
                                <img src="{{ Storage::url($tour->image) }}" alt="Ảnh hiện tại"
                                     class="w-20 h-16 object-cover rounded-lg border">
                                <span class="text-xs text-gray-500">Ảnh hiện tại</span>
                            </div>
                        @endif
                        <input type="file" id="image" name="image" accept="image/jpg,image/jpeg,image/png"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm outline-none"
                               onchange="previewImage(this)">
                        @error('image')<p class="mt-1.5 text-xs text-red-600">⚠ {{ $message }}</p>@enderror
                        <img id="imagePreview" src="#" alt="Preview" class="mt-2 hidden w-32 h-24 object-cover rounded-lg border">
                        <p class="mt-1 text-xs text-gray-400">Để trống nếu không muốn thay đổi ảnh</p>
                    </div>

                    {{-- Mô tả --}}
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Mô tả <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" name="description" rows="5"
                                  class="w-full px-4 py-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-none
                                         {{ $errors->has('description') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}"
                                  placeholder="Mô tả chi tiết về tour...">{{ old('description', $tour->description) }}</textarea>
                        @error('description')<p class="mt-1.5 text-xs text-red-600">⚠ {{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
                    <button type="submit"
                            class="px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                        Cập nhật tour
                    </button>
                    <a href="{{ route('admin.tours.index') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-admin-layout>

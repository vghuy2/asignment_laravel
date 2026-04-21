<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255|unique:tours,name,' . $this->route('tour'),
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'duration'    => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Tên tour không được để trống.',
            'name.unique'          => 'Tên tour này đã tồn tại.',
            'description.required' => 'Mô tả không được để trống.',
            'price.required'       => 'Giá tour không được để trống.',
            'price.numeric'        => 'Giá tour phải là số.',
            'price.min'            => 'Giá tour phải lớn hơn 0.',
            'duration.required'    => 'Số ngày không được để trống.',
            'duration.integer'     => 'Số ngày phải là số nguyên.',
            'duration.min'         => 'Số ngày phải ít nhất là 1.',
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists'   => 'Danh mục không tồn tại.',
            'image.image'          => 'File phải là hình ảnh.',
            'image.mimes'          => 'Ảnh phải có định dạng: jpg, jpeg, png.',
            'image.max'            => 'Kích thước ảnh tối đa là 2MB.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

class ProductRequest extends FormRequest
{
    private const MAX_IMAGES = 10;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'uuid', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:150'],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'description' => ['nullable', 'string'],
            'is_active'   => ['required', 'boolean'],

            // Foto baru
            'images'      => ['nullable', 'array'],
            'images.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // ID foto lama yang dipertahankan (saat edit)
            'keep'        => ['nullable', 'array'],
            'keep.*'      => ['uuid'],

            // Opsional: varian produk (tabel product_options)
            'options'         => ['nullable', 'array', 'max:20'],
            'options.*.title' => ['required', 'string', 'max:255'],
            'options.*.value' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.uuid'     => 'Kategori tidak valid.',
            'category_id.exists'   => 'Kategori tidak ditemukan.',
            'name.required'        => 'Nama produk wajib diisi.',
            'name.max'             => 'Nama produk maksimal 150 karakter.',
            'price.required'       => 'Harga wajib diisi.',
            'price.numeric'        => 'Harga harus berupa angka.',
            'price.min'            => 'Harga tidak boleh negatif.',
            'price.max'            => 'Harga terlalu besar.',
            'images.*.image'       => 'File harus berupa gambar.',
            'images.*.mimes'       => 'Format foto harus jpg, jpeg, png, atau webp.',
            'images.*.max'         => 'Ukuran tiap foto maksimal 2 MB.',
            'options.*.title.required' => 'Judul opsi wajib diisi.',
            'options.*.value.required' => 'Nilai opsi wajib diisi.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $total = count((array) $this->input('keep', []))
                + count(Arr::wrap($this->file('images', [])));

            if ($total > self::MAX_IMAGES) {
                $v->errors()->add('images', 'Maksimal ' . self::MAX_IMAGES . ' foto per produk.');
            }
        });
    }
}
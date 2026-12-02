<?php

namespace App\Http\Requests;

use App\Enums\GalleryCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::enum(GalleryCategory::class)],
            'description' => ['nullable', 'string', 'max:1000'],
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul album wajib diisi.',
            'title.max' => 'Judul album maksimal 120 karakter.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.enum' => 'Kategori yang dipilih tidak valid.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'images.required' => 'Minimal satu foto wajib diunggah.',
            'images.array' => 'Format unggahan foto tidak valid.',
            'images.min' => 'Minimal satu foto wajib diunggah.',
            'images.max' => 'Maksimal 20 foto dalam satu kali unggah.',
            'images.*.required' => 'Setiap berkas foto wajib diunggah.',
            'images.*.image' => 'Setiap berkas harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5MB.',
        ];
    }
}

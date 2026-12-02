<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAlbumPhotosRequest extends FormRequest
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
            'images.required' => 'Pilih minimal satu foto untuk diunggah.',
            'images.array' => 'Format unggahan foto tidak valid.',
            'images.min' => 'Pilih minimal satu foto untuk diunggah.',
            'images.max' => 'Maksimal 20 foto dalam satu kali unggah.',
            'images.*.required' => 'Setiap berkas foto wajib diunggah.',
            'images.*.image' => 'Setiap berkas harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5MB.',
        ];
    }
}

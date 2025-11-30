<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "category_id" => "required",
            'title' => 'required|string|max:255',
            'text' => 'required|string',
            'url' => 'nullable|url',
            'img' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

     public function messages(): array
    {
        return [
            'category_id.required' => 'Kateqoriya seçilməlidir.',
            'category_id.exists' => 'Bu kateqoriya mövcud deyil.',
            'title.required' => 'Başlıq vacibdir.',
            'text.required' => 'Mətn sahəsi boş ola bilməz.',
            'url.url' => 'URL düzgün formatda deyil.',
        ];
    }
}

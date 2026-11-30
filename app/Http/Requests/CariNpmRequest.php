<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CariNpmRequest extends FormRequest
{
    /**
     * Semua pengunjung publik diizinkan melakukan pencarian NPM.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi input NPM sebagai teks 1–30 digit angka.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $maxLength = (int) config('pengumuman.npm_max_length', 30);

        return [
            'npm' => [
                'bail',
                'required',
                'string',
                'regex:/^[0-9]+$/',
                'max:'.$maxLength,
            ],
        ];
    }

    /**
     * Pesan validasi sesuai redaksi yang disepakati pada PRD.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'npm.required' => config('pengumuman.messages.npm_required'),
            'npm.string' => config('pengumuman.messages.npm_numeric'),
            'npm.regex' => config('pengumuman.messages.npm_numeric'),
            'npm.max' => config('pengumuman.messages.npm_max'),
        ];
    }
}

<?php

namespace App\Http\Requests\Settings;

use App\Services\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UploadCompanyLogoRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $allowedMimes = implode(',', (array) config('company.logo.allowed_mimes', [
            'image/jpeg',
            'image/png',
            'image/webp',
        ]));

        return [
            'logo' => [
                'required',
                'file',
                'image',
                'mimetypes:'.$allowedMimes,
                'max:'.(int) config('company.logo.max_size_kb', 2048),
            ],
        ];
    }

    /**
     * Return a consistent API response when validation fails.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::error('Validation failed', $validator->errors()->toArray(), 422),
        );
    }
}

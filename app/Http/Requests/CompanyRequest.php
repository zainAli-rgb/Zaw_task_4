<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use \Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Http\Exceptions\HttpResponseException;
class CompanyRequest extends FormRequest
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
            'name' => 'required',
            'email' => 'required|email',
            'website' => 'required',
            'image' => 'required',
        ];

    }
    /**
     * This function adds custom messages for fields
     * @return array{email.email: string, email.required: string, image: string, name: string, website: string}
     */
    public function messages(): array
    {
        return [
            'name' => 'The Full name should be provided',
            'email.email' => 'It is not valid email address',
            'email.required' => 'This email field is mandatory',
            'website' => 'Provide Companies email address',
            'image' => 'image is in invalid format',
        ];
    }
    /**
     * This function is responsible to
     * handle validation failure
     * @param \Illuminate\Contracts\Validation\Validator $validator
     * @return void
     */
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect()->back()->withErrors($validator)->withInput()
        );
    }
}

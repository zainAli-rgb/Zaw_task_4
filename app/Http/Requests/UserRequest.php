<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use \Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Http\Exceptions\HttpResponseException;



class UserRequest extends FormRequest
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
            'email' => 'email|required',
            'password' => 'required',
            'role' => 'nullable|string',
        ];


    }
    /**
     * This function makes custom error messages
     * during backend validation
     */
    public function messages(): array
    {
        return [
            'name' => 'Please provide name',
            'email.email' => 'Email format is incorrect',
            'email.required' => 'This field is required',
            'password' => 'Password field is mandatory',
            'phoneNumber' => 'This field is mandatory',
            'status' => 'Required',
            'Role' => 'must be a string',
        ];
    }
    /**
     * This function handles the validation failure
     * case
     * @param \Illuminate\Contracts\Validation\Validator $validator
     * @return \Illuminate\Http\JsonResponse
     */
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect()->back()->withErrors($validator)->withInput()
        );

    }

}

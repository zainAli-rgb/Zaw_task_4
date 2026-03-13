<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use \Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class EmployeeRequest extends FormRequest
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
            'companyName' => 'required|exists:companies,name',
            'phone' => 'required',
        ];


    }
    /**
     * This mesages function is to add
     * custom error messages
     */

    public function messages(): array
    {
        return [
            'firstName' => 'Your first Name is mandatory',
            'lastName' => 'Your last Name is mandatory',
            'email.email' => 'Email format is not correct',
            'email.required' => 'Email field is mandatory',
            'companyName' => 'This company is not registered yet',
            'phone' => 'Enter Phone Number',
        ];
    }
    /**
     * This failedValidation function is responsible to
     * handle validation failure response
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


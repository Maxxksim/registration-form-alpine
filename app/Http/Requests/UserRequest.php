<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Symfony\Component\Intl\Countries;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birthdate' => ['required', 'date', 'date_format:Y-m-d', 'before_or_equal:tomorrow'],
            'report_subject' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20', 'phone:AUTO'],
            'country' => ['required', 'string', 'max:100', Rule::in(Countries::getNames('en'))],
            'email' => ['required', 'string', 'email', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.phone' => 'Please enter a valid phone number.',
            'country.in' => 'The selected country does not exist.'
        ];
    }
}

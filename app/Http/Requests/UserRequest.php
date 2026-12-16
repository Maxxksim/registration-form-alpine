<?php

namespace App\Http\Requests;

use App\Models\UserDetail;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Symfony\Component\Intl\Countries;

class UserRequest extends BaseUserRequest
{
    public function rules(): array
    {
        $rules = Arr::except(parent::rules(), (new UserDetail())->getFillable());
        $rules['email'][] = Rule::unique('users')->ignore($this->session()->get('userData.email'), 'email');

        return $rules;
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests;


use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;


class StepOneRequest extends MemberRequest
{
    public function rules(): array
    {
        $rules = Arr::except(parent::rules(), ['company', 'position', 'about_me', 'photo']);
        $rules['email'][] = Rule::unique('members')->ignore($this->session()->get('memberData.email'), 'email');

        return $rules;
    }
}
<?php

namespace App\Http\Requests;

use App\Models\MemberDetail;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class MemberRequest extends BaseMemberRequest
{
    public function rules(): array
    {
        $rules = Arr::except(parent::rules(), (new MemberDetail())->getFillable());
        $rules['email'][] = Rule::unique('users')->ignore($this->session()->get('userData.email'), 'email');

        return $rules;
    }
}

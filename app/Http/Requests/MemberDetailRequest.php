<?php

namespace App\Http\Requests;


use App\Models\MemberDetail;
use Illuminate\Support\Arr;

class MemberDetailRequest extends BaseMemberRequest
{
    public function rules(): array
    {
        return Arr::only(parent::rules(), (new MemberDetail())->getFillable());
    }
}

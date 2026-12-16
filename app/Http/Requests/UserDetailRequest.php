<?php

namespace App\Http\Requests;

use App\Models\UserDetail;
use Illuminate\Support\Arr;

class UserDetailRequest extends BaseUserRequest
{
    public function rules(): array
    {
        return Arr::only(parent::rules(), (new UserDetail())->getFillable());
    }
}

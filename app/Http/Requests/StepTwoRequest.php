<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Support\Arr;

class StepTwoRequest extends MemberRequest
{
    public function rules(): array
    {
        return Arr::only(parent::rules(), ['company', 'position', 'about_me', 'photo']);
    }
}

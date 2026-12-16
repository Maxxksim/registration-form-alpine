<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('path_to_photo', 'company', 'position', 'about_me')]
class MemberDetail extends Model
{
    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}


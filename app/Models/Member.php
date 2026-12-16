<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'first_name',
    'last_name',
    'birthdate',
    'report_subject',
    'country',
    'phone',
    'email',
    'is_visible',
])]
class Member extends Model
{
    public function details(): HasOne
    {
        return $this->hasOne(MemberDetail::class)->withDefault();
    }

    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    public static function membersCount(): int
    {
        return static::query()->visible()->count();
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'full_name' => "$this->first_name $this->last_name",
            'photo_url' => $this->getPhotoUrl(),
            'report_subject' => $this->report_subject,
            'email' => $this->email,
        ];
    }

    private function getPhotoUrl(): string
    {
        if ($pathToPhoto = $this->details->path_to_photo) {
            return asset(Storage::url($pathToPhoto));
        }

        return asset('images/default/default-photo.webp');
    }
}

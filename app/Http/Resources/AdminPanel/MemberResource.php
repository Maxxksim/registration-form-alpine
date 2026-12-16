<?php

namespace App\Http\Resources\AdminPanel;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'birthdate' => $this->birthdate,
            'report_subject' => $this->report_subject,
            'phone' => $this->phone,
            'country' => $this->country,
            'email' => $this->email,
            'company' => $this->details->company,
            'position' => $this->details->position,
            'about_me' => $this->details->about_me,
            'photo_url' => $this->getPhotoUrl(),
            'is_visible' => $this->is_visible,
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

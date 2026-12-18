<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\traits\UploadPhoto;
use App\Http\Requests\UpdateMemberRequest;
use App\Http\Resources\AdminPanel\MemberResource as AdminPanelMemberResource;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class MemberController extends Controller
{
    use UploadPhoto;

    public function index(): View
    {
        $members = Member::visible()
            ->latest()
            ->paginate()
            ->through(fn (Member $member) => (new MemberResource($member))->resolve());

        return view('members', ['members' => $members]);
    }

    public function switchVisibility(Member $member, Request $request): JsonResponse
    {
        $member->is_visible = $request->validate(['is_visible' => ['required', 'boolean']])['is_visible'];
        $member->save();

        return response()->json(['is_visible' => $member->is_visible], Response::HTTP_OK);
    }

    public function delete(Member $member): JsonResponse
    {
        if ($member->path_to_photo) {
            Storage::disk('public')->delete($member->path_to_photo);
        }
        $member->delete();

        return response()->json(['id' => $member->id], Response::HTTP_OK);
    }

    public function update(Member $member, UpdateMemberRequest $updateMemberRequest): JsonResponse
    {
        $validatedData = $updateMemberRequest->safe()->except('photo');
        $validatedData['path_to_photo'] = $this->uploadPhotoIfExists($updateMemberRequest, $member->path_to_photo);
        $member->update($validatedData);

        return response()->json((new AdminPanelMemberResource($member))->resolve(), Response::HTTP_OK);
    }
}

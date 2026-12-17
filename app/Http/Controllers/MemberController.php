<?php

namespace App\Http\Controllers;

use App\Http\Controllers\traits\UploadPhoto;
use App\Http\Requests\UpdateMemberRequest;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class MemberController extends Controller
{
    use UploadPhoto;
    public function index(): View
    {
        $members = Member::with('details')
            ->latest()
            ->paginate()
            ->through(fn(Member $member) => (new MemberResource($member))->resolve());

        return view('members', ['members' => $members]);
    }
}

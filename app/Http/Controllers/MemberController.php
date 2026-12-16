<?php

namespace App\Http\Controllers;

use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        $members = Member::visible()
            ->with('details')
            ->latest()
            ->paginate()
            ->through(fn (Member $member) => (new MemberResource($member))->resolve());

        return view('members', ['members' => $members]);
    }
}

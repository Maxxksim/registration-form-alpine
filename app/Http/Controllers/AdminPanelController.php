<?php

namespace App\Http\Controllers;

use App\Http\Resources\AdminPanel\MemberResource;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\Intl\Countries;

class AdminPanelController extends Controller
{
    public function index(): RedirectResponse|View
    {
        if (!Auth::check()) {
            return redirect(route('admin.login.index'));
        }

        $members = Member::visible()
            ->with('details')
            ->latest()
            ->paginate()
            ->through(fn (Member $member) => (new MemberResource($member))->resolve());

        return view('admin-panel', [
            'members' => $members,
            'countries' => Countries::getNames('en'),
        ]);
    }
}

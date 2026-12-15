<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function index(): View
    {
        $members = User::visible()
            ->with('details')
            ->latest()
            ->paginate(3)
            ->through(fn (User $user) => (new UserResource($user))->resolve());

        return view('members', ['members' => $members]);
    }
}

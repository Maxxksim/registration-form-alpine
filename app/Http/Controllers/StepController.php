<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Intl\Countries;

class StepController extends Controller
{
    public function index(Request $request): View
    {
        return view('registration', [
            'currentStep' => $request->session()->get('currentStep', 'one'),
            'countries' => Countries::getNames('en'),
            'memberData' => $request->session()->get('memberData', []),
            'countMembers' => User::visible()->count(),
            'initCountry' => $this->initCountry($request),
        ]);
    }

    public function stepOne(UserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $member = User::updateOrCreate(['email' => $data['email']], $data);

        $request->session()->put(['currentStep' => 'two', 'memberData' => $member->getAttributes()]);

        return response()->json(['step' => 'two']);
    }

    /*
    public function stepTwo(UserStepTwoRequest $request): JsonResponse
    {
        $member = User::find($request->session()->get('memberData')['id'] ?? null);

        if (!$member) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->flash('error', 'We couldn\'t find your registration. Please pass the first step again.');

            return response()->json(status: 409);
        }

        $data = $request->safe()->except('photo');
        $data['path_to_photo'] = $this->uploadPhotoIfExists($request, $member->path_to_photo);
        $member->update($data);

        $request->session()->put('currentStep', 'thanks');

        return response()->json(['step' => 'thanks', 'countMembers' => User::visible()->count()]);
    }

    public function startOver(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('register');
    }
    */

    private function initCountry(Request $request)
    {
        try {
            $initialCountry = Cache::remember("initCountryFor:{$request->ip()}", now()->addDay(), fn() => Http::timeout(3)->get("https://ipapi.co/{$request->ip()}/json")->json('country_code'));
        } catch (ConnectionException) {
            $initialCountry = 'US';
        }

        return $initialCountry;
    }
}

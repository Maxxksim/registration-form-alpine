<?php

namespace App\Http\Controllers;

use App\Http\Controllers\traits\UploadPhoto;
use App\Http\Requests\UserDetailRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Intl\Countries;

class StepController extends Controller
{
    use UploadPhoto;

    public function index(Request $request): View
    {
        return view('registration', [
            'currentStep' => $request->session()->get('currentStep', 'one'),
            'countries' => Countries::getNames('en'),
            'userData' => $request->session()->get('userData'),
            'countMembers' => User::membersCount(),
            'initCountry' => $this->initCountry($request),
            'sharingData' => [
                'text' => config('sharing.text'),
                'url' => config('sharing.url'),
            ],
        ]);
    }

    public function stepOne(UserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = User::updateOrCreate(['email' => $data['email']], $data);

        $request->session()->put(['currentStep' => 'two', 'userData' => $user->getAttributes()]);

        return response()->json(['currentStep' => 'two'], Response::HTTP_OK);
    }

    public function stepTwo(UserDetailRequest $request): JsonResponse
    {
        $user = User::find($request->session()->get('userData')['id'] ?? null);

        if (!$user) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->flash('error', 'We couldn\'t find your registration. Please pass the first step again.');

            return response()->json([], Response::HTTP_CONFLICT);
        }

        $data = $request->safe()->except('photo');
        $data['path_to_photo'] = $this->uploadPhotoIfExists($request, $user->details?->path_to_photo);

        $user->details()->create($data);

        $request->session()->put('currentStep', 'sharing');

        return response()->json([
            'currentStep' => 'sharing',
            'countMembers' => User::membersCount(),
        ], Response::HTTP_OK);
    }

    public function startOver(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index.show');
    }

    private function initCountry(Request $request)
    {
        try {
            $initialCountry = Cache::remember("initCountryFor:{$request->ip()}", now()->addDay(), fn() => Http::timeout(3)->get("https://ipapi.co/{$request->ip()}/json")->json('country_code'));
        } catch (ConnectionException) {
            $initialCountry = 'US';
        }

        return $initialCountry;
    }

    public function back(Request $request): Response
    {
        $request->session()->put('currentStep', 'one');

        return response()->json(['currentStep' => 'one']);
    }
}

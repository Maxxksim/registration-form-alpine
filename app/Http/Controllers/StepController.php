<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\traits\UploadPhoto;
use App\Http\Requests\StepOneRequest;
use App\Http\Requests\StepTwoRequest;
use App\Models\Member;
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
            'memberData' => $request->session()->get('memberData'),
            'countMembers' => Member::membersCount(),
            'initCountry' => $this->initCountry($request),
            'sharingData' => [
                'text' => config('sharing.text'),
                'url' => config('sharing.url'),
            ],
        ]);
    }

    public function stepOne(StepOneRequest $request): JsonResponse
    {
        $data = $request->validated();
        $member = Member::updateOrCreate(['email' => $data['email']], $data);

        $request->session()->put(['currentStep' => 'two', 'memberData' => $member->getAttributes()]);

        return response()->json(['currentStep' => 'two'], Response::HTTP_OK);
    }

    public function stepTwo(StepTwoRequest $request): JsonResponse|RedirectResponse
    {
        $member = Member::find($request->session()->get('memberData')['id'] ?? null);

        if (! $member) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->flash('error', "We couldn't find your registration. Please, try to pass the first step again.");

            return response()->json(['redirect' => route('index.show')]);
        }

        $data = $request->safe()->except('photo');
        $data['path_to_photo'] = $this->uploadPhotoIfExists($request, $member->path_to_photo);

        $member->update($data);

        $request->session()->put('currentStep', 'sharing');

        return response()->json([
            'currentStep' => 'sharing',
            'countMembers' => Member::membersCount(),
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
            $initialCountry = Cache::remember("initCountryFor:{$request->ip()}", now()->addDay(), fn () => Http::timeout(3)->get("https://ipapi.co/{$request->ip()}/json")->json('country_code'));
        } catch (ConnectionException) {
            $initialCountry = 'US';
        }

        return $initialCountry;
    }

    public function back(Request $request): JsonResponse
    {
        $request->session()->put('currentStep', 'one');

        return response()->json(['currentStep' => 'one']);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleOrderSteps
{
    private const array STEPS_ORDER = ['one' => 1, 'two' => 2, 'sharing' => 3];

    public function handle(Request $request, Closure $next, string $step): Response
    {
        $currentStep = $request->session()->get('currentStep');

        if (! $currentStep) {
            $currentStep = 'one';
            $request->session()->put('currentStep', $currentStep);
        }

        if (self::STEPS_ORDER[$step] > self::STEPS_ORDER[$currentStep]) {
            return to_route('index.show')
                ->withErrors(['error' => "You must pass step {$currentStep} first."]);
        }

        if ($currentStep === 'sharing' && $step !== 'sharing') {
            return to_route('index.show');
        }

        return $next($request);
    }
}

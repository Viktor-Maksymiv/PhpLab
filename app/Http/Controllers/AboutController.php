<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class AboutController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'system' => 'Електронна система продажу квитків до кінотеатру',
            'laravel' => app()->version(),
            'php' => PHP_VERSION,
        ]);
    }
}

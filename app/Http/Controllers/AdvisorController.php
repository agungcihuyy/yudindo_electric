<?php

namespace App\Http\Controllers;

use App\Services\GeminiAdvisorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdvisorController extends Controller
{
    /**
     * Answer a natural-language product consultation.
     */
    public function ask(Request $request, GeminiAdvisorService $advisor): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        return response()->json($advisor->answer($validated['message']));
    }
}

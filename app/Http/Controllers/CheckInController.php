<?php

namespace App\Http\Controllers;

use App\Services\CheckInService;
use App\Services\CheckInStats;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function validateToken(Request $request, CheckInService $checkInService, CheckInStats $stats): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:500'],
        ]);

        $result = $checkInService->validate($validated['token']);

        return response()->json([
            'state' => $result['state'],
            'message' => $result['message'],
            'html' => view('checkin.result', ['result' => $result])->render(),
            'stats' => $stats->summary(),
        ]);
    }

    public function store(Request $request, CheckInService $checkInService, CheckInStats $stats): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:500'],
        ]);

        $result = $checkInService->checkIn($validated['token'], $request->user());

        $httpStatus = in_array($result['state'], ['checked_in', 'already'], true) ? 200 : 422;

        return response()->json([
            'state' => $result['state'],
            'message' => $result['message'],
            'html' => view('checkin.result', ['result' => $result])->render(),
            'stats' => $stats->summary(),
        ], $httpStatus);
    }

    public function stats(CheckInStats $stats): JsonResponse
    {
        return response()->json([
            'stats' => $stats->summary(),
        ]);
    }
}

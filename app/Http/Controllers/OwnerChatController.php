<?php

namespace App\Http\Controllers;

use App\Services\AI\OwnerChatService;
use App\Services\AI\OwnerStatisticsService;
use App\Support\PartnerAccess;
use Illuminate\Http\Request;
use RuntimeException;

class OwnerChatController extends Controller
{
    public function index(Request $request)
    {
        $owner = PartnerAccess::owner($request);

        return view('owner-ai.index', [
            'owner' => $owner,
        ]);
    }

    public function statistics(
        Request $request,
        OwnerStatisticsService $statistics
    ) {
        $owner = PartnerAccess::owner($request);

        return response()
            ->json($statistics->snapshot($owner))
            ->header('Cache-Control', 'private, no-store');
    }

    public function send(Request $request, OwnerChatService $chat)
    {
        $owner = PartnerAccess::owner($request);

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $key = 'owner_ai_history.'.$owner->id;
        $history = $request->session()->get($key, []);

        try {
            $result = $chat->reply(
                $owner,
                $data['message'],
                $history
            );
        } catch (RuntimeException) {
            return response()->json([
                'message' => 'AI temporarily unavailable. Please try again later.',
            ], 503);
        }

        $history[] = [
            'user' => $data['message'],
            'assistant' => mb_substr($result['reply'], 0, 3000),
        ];

        $request->session()->put(
            $key,
            array_slice($history, -6)
        );

        return response()
            ->json($result)
            ->header('Cache-Control', 'private, no-store');
    }

    public function clear(Request $request)
    {
        $owner = PartnerAccess::owner($request);

        $request->session()->forget(
            'owner_ai_history.'.$owner->id
        );

        return response()->json(['ok' => true]);
    }
}

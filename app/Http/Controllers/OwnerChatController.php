<?php

namespace App\Http\Controllers;

use App\Services\AI\ConversationHistory;
use App\Services\AI\OwnerChatService;
use App\Services\AI\OwnerStatisticsService;
use App\Support\PartnerAccess;
use Illuminate\Http\Request;
use RuntimeException;

class OwnerChatController extends Controller
{
    private function historyKey($owner): string
    {
        $selected = \App\Support\OwnerWorkspace::current($owner);

        return 'owner_ai_history.'.$owner->id.($selected ? '.'.$selected['type'].':'.$selected['id'] : '');
    }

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

    public function send(Request $request, OwnerChatService $chat, ConversationHistory $conversations)
    {
        $owner = PartnerAccess::owner($request);

        $data = $request->validate([
            'message' => 'required|string|max:2000',
            'conversation_id' => 'nullable|uuid',
        ]);

        $key = $this->historyKey($owner);
        $id = $data['conversation_id'] ?? null;
        $history = $id ? $conversations->context($request, 'owner', $id) : $request->session()->get($key, []);

        try {
            $result = $chat->reply(
                $owner,
                $data['message'],
                $history
            );
        } catch (RuntimeException) {
            return response()->json([
                'message' => __('AI temporarily unavailable. Please try again later.'),
            ], 503);
        }

        if ($id) {
            $conversations->append($request, 'owner', $id, $data['message'], $result);

            return response()->json($result)->header('Cache-Control', 'private, no-store');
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
            $this->historyKey($owner)
        );

        return response()->json(['ok' => true]);
    }
}

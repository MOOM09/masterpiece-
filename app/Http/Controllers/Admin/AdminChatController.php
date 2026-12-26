<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AI\AdminChatService;
use App\Services\AI\AdminStatisticsService;
use Illuminate\Http\Request;
use RuntimeException;

class AdminChatController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user && $user->is_active && $user->isAdmin(),
            403
        );
    }

    private function historyKey(Request $request): string
    {
        return 'admin_ai_history.'.$request->user()->id;
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin-ai.index');
    }

    public function statistics(
        Request $request,
        AdminStatisticsService $statistics
    ) {
        $this->authorizeAdmin($request);

        return response()
            ->json($statistics->snapshot())
            ->header('Cache-Control', 'private, no-store');
    }

    public function send(Request $request, AdminChatService $chat)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $key = $this->historyKey($request);
        $history = $request->session()->get($key, []);

        try {
            $result = $chat->reply(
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
        $this->authorizeAdmin($request);

        $request->session()->forget(
            $this->historyKey($request)
        );

        return response()->json(['ok' => true]);
    }
}

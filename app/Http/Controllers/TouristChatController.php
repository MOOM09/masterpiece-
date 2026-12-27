<?php

namespace App\Http\Controllers;

use App\Models\Governorate;
use App\Services\AI\ConversationHistory;
use App\Services\AI\TouristChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use RuntimeException;

class TouristChatController extends Controller
{
    public function index()
    {
        return view('public.pages.ai-chat', ['governorates' => Governorate::where('is_active', true)->orderBy('id')->get(['id', 'name'])]);
    }

    public function send(Request $request, TouristChatService $chat, ConversationHistory $conversations)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
            'conversation_id' => 'nullable|uuid',
            'budget' => 'nullable|numeric|min:0|max:1000000',
            'governorate_id' => 'nullable|integer|exists:governorates,id',
            'city' => 'nullable|in:amman,aqaba,maan',
            'check_in' => 'nullable|required_with:check_out|date_format:Y-m-d|after_or_equal:today|before_or_equal:'.today()->addYear()->toDateString(),
            'check_out' => 'nullable|required_with:check_in|date_format:Y-m-d|after:check_in|before_or_equal:'.today()->addYear()->addDays(30)->toDateString(),
            'adults' => 'nullable|integer|min:1|max:4',
        ]);
        if (! empty($data['check_in']) && Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out'])) > 30) {
            return response()->json(['message' => 'Maximum stay is 30 nights.'], 422);
        }
        abort_if($request->user() && ! $request->user()->is_active, 403);
        $id = $data['conversation_id'] ?? null;
        unset($data['conversation_id']);
        $history = $id ? $conversations->context($request, 'tourist', $id) : $request->session()->get('tourist_ai_history', []);
        try {
            $result = $chat->reply($data, $history);
        } catch (RuntimeException) {
            return response()->json(['message' => __('AI temporarily unavailable. Please try again later.')], 503);
        }
        if ($id) {
            $conversations->append($request, 'tourist', $id, $data['message'], $result);

            return response()->json($result)->header('Cache-Control', 'private, no-store');
        }
        $history[] = ['user' => $data['message'], 'assistant' => mb_substr($result['reply'], 0, 3000)];
        $request->session()->put('tourist_ai_history', array_slice($history, -6));

        return response()->json($result);
    }

    public function clear(Request $request)
    {
        $request->session()->forget('tourist_ai_history');

        return response()->json(['ok' => true]);
    }
}

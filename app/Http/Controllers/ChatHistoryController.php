<?php

namespace App\Http\Controllers;

use App\Services\AI\ConversationHistory;
use App\Support\PartnerAccess;
use Illuminate\Http\Request;

class ChatHistoryController extends Controller
{
    public function __construct(private readonly ConversationHistory $history) {}

    private function scope(Request $request): string
    {
        $scope = $request->route('scope');
        if ($scope === 'owner') {
            PartnerAccess::owner($request);
        } elseif ($scope === 'admin') {
            abort_unless($request->user()?->is_active && $request->user()->isAdmin(), 403);
        } else {
            abort_unless($scope === 'tourist' && (! $request->user() || $request->user()->is_active), 403);
        }

        return $scope;
    }

    private function result(array $data, int $status = 200)
    {
        return response()->json($data, $status)->header('Cache-Control', 'private, no-store');
    }

    public function index(Request $request)
    {
        return $this->result(['conversations' => $this->history->listing($request, $this->scope($request))]);
    }

    public function store(Request $request)
    {
        return $this->result($this->history->create($request, $this->scope($request)), 201);
    }

    public function show(Request $request, string $id)
    {
        return $this->result($this->history->show($request, $this->scope($request), $id));
    }

    public function update(Request $request, string $id)
    {
        $scope = $this->scope($request);
        $data = $request->validate(['title' => 'required|string|max:120']);
        $this->history->rename($request, $scope, $id, $data['title']);

        return $this->result(['ok' => true]);
    }

    public function destroy(Request $request, string $id)
    {
        $this->history->delete($request, $this->scope($request), $id);

        return $this->result(['ok' => true]);
    }
}

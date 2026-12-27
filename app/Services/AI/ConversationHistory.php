<?php

namespace App\Services\AI;

use App\Models\AiConversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ConversationHistory
{
    private function storageScope(Request $request, string $scope): string
    {
        if ($scope === 'owner' && ($owner = $request->user()?->owner)) {
            if ($selected = \App\Support\OwnerWorkspace::current($owner)) {
                return 'owner:'.$selected['type'].':'.$selected['id'];
            }
        }

        return $scope;
    }

    private function query(Request $request, string $scope)
    {
        return AiConversation::query()->where('user_id', $request->user()->id)->where('scope', $this->storageScope($request, $scope));
    }

    private function key(string $scope): string
    {
        return 'vj_chat_threads.'.$scope;
    }

    private function guestThreads(Request $request, string $scope): array
    {
        abort_unless($scope === 'tourist', 403);

        return $request->session()->get($this->key($scope), []);
    }

    private function guest(Request $request, string $scope, string $id): array
    {
        $threads = $this->guestThreads($request, $scope);
        abort_unless(isset($threads[$id]), 404);

        return $threads[$id];
    }

    private function summary(AiConversation $row): array
    {
        return ['id' => $row->id, 'title' => $row->title !== '' ? $row->title : __('New conversation'), 'updated_at' => $row->updated_at?->toIso8601String()];
    }

    public function listing(Request $request, string $scope): array
    {
        if ($request->user()) {
            return $this->query($request, $scope)->latest('updated_at')->get(['id', 'title', 'updated_at'])
                ->map(fn (AiConversation $row) => $this->summary($row))->all();
        }

        $threads = array_values($this->guestThreads($request, $scope));
        usort($threads, fn ($a, $b) => strcmp($b['updated_at'], $a['updated_at']));

        return array_map(fn ($row) => array_replace(array_diff_key($row, ['turns' => true]), ['title' => $row['title'] !== '' ? $row['title'] : __('New conversation')]), $threads);
    }

    public function create(Request $request, string $scope): array
    {
        $id = (string) Str::uuid();
        $title = '';
        if ($request->user()) {
            return DB::transaction(function () use ($request, $scope, $id, $title) {
                // Serialize creation for this account, including across devices.
                User::query()->whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
                abort_if($this->query($request, $scope)->count() >= 40, 422, 'Delete an old conversation first.');
                $row = AiConversation::create([
                    'id' => $id, 'user_id' => $request->user()->id, 'scope' => $this->storageScope($request, $scope),
                    'title' => $title, 'turns' => [],
                ]);

                return $this->summary($row) + ['turns' => []];
            });
        }

        $threads = $this->guestThreads($request, $scope);
        abort_if(count($threads) >= 8, 422, 'Delete an old conversation or sign in.');
        $threads[$id] = ['id' => $id, 'title' => $title, 'turns' => [], 'updated_at' => now()->toIso8601String()];
        $request->session()->put($this->key($scope), $threads);

        return array_replace($threads[$id], ['title' => __('New conversation')]);
    }

    public function show(Request $request, string $scope, string $id): array
    {
        if ($request->user()) {
            $row = $this->query($request, $scope)->findOrFail($id);

            return $this->summary($row) + ['turns' => $row->turns];
        }

        $thread = $this->guest($request, $scope, $id);
        $thread['title'] = $thread['title'] !== '' ? $thread['title'] : __('New conversation');

        return $thread;
    }

    public function context(Request $request, string $scope, string $id): array
    {
        $turns = $this->show($request, $scope, $id)['turns'];
        abort_if(count($turns) >= ($request->user() ? 100 : 15), 422, 'Start a new conversation to continue.');

        return array_map(fn ($turn) => [
            'user' => $turn['user'], 'assistant' => mb_substr($turn['result']['reply'], 0, 3000),
        ], array_slice($turns, -6));
    }

    public function append(Request $request, string $scope, string $id, string $message, array $result): void
    {
        $result = array_intersect_key($result, array_flip(['reply', 'costs', 'estimated_total_jod', 'remaining_jod', 'map_url']));
        $result['reply'] = mb_substr((string) ($result['reply'] ?? ''), 0, 10000);
        $turn = ['user' => $message, 'result' => $result];

        if ($request->user()) {
            DB::transaction(function () use ($request, $scope, $id, $message, $turn) {
                $row = $this->query($request, $scope)->lockForUpdate()->findOrFail($id);
                $turns = $row->turns;
                abort_if(count($turns) >= 100, 422, 'Start a new conversation to continue.');
                if (! $turns && $row->title === '') {
                    $row->title = Str::limit($message, 70, '…');
                }
                $turns[] = $turn;
                $row->turns = $turns;
                $row->save();
            });

            return;
        }

        $thread = $this->guest($request, $scope, $id);
        abort_if(count($thread['turns']) >= 15, 422, 'Start a new conversation to continue.');
        if (! $thread['turns'] && $thread['title'] === '') {
            $thread['title'] = Str::limit($message, 70, '…');
        }
        $thread['turns'][] = $turn;
        $thread['updated_at'] = now()->toIso8601String();
        $request->session()->put($this->key($scope).'.'.$id, $thread);
    }

    public function rename(Request $request, string $scope, string $id, string $title): void
    {
        if ($request->user()) {
            $row = $this->query($request, $scope)->findOrFail($id);
            $row->title = $title;
            $row->save();

            return;
        }

        $thread = $this->guest($request, $scope, $id);
        $thread['title'] = $title;
        $request->session()->put($this->key($scope).'.'.$id, $thread);
    }

    public function delete(Request $request, string $scope, string $id): void
    {
        if ($request->user()) {
            $this->query($request, $scope)->findOrFail($id)->delete();

            return;
        }

        $this->guest($request, $scope, $id);
        $request->session()->forget($this->key($scope).'.'.$id);
    }
}

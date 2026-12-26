<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Cache;
use RuntimeException;

class GeminiUsageBudget
{
    public function reserve(): void
    {
        $key = 'vj-ai:attempts:'.now('UTC')->toDateString();
        $limit = max(0, (int) config('gemini.daily_attempt_limit'));

        Cache::lock($key.':lock', 10)->block(3, function () use ($key, $limit): void {
            $used = (int) Cache::get($key, 0);

            if ($used >= $limit) {
                throw new RuntimeException('AI daily usage limit reached.');
            }

            if (! Cache::put($key, $used + 1, now('UTC')->addDays(2))) {
                throw new RuntimeException('AI usage budget is unavailable.');
            }
        });
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

final class SchedulerHeartbeat
{
    private const CACHE_KEY = 'diagnostics:scheduler:last-run';

    public static function record(): void
    {
        Cache::forever(self::CACHE_KEY, now()->timestamp);
    }

    public static function lastRun(): ?Carbon
    {
        $timestamp = Cache::get(self::CACHE_KEY);

        return $timestamp === null ? null : Carbon::createFromTimestamp($timestamp, config('app.timezone'));
    }
}

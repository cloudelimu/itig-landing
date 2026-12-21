<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class HeroSlideSequenceLock
{
    /**
     * Serialize changes to slide order and the active-slide limit.
     */
    public function run(Closure $operation): mixed
    {
        return DB::transaction(function () use ($operation): mixed {
            $lock = DB::table('hero_slide_sequence_locks')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            if ($lock === null) {
                throw new RuntimeException('The hero slide sequence lock is not initialized.');
            }

            return $operation();
        });
    }
}

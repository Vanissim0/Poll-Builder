<?php

namespace App\Infrastructure\Persistence\Polls;

use App\Domain\Polls\Contracts\PollRepositoryInterface;
use App\Models\Poll;
use Illuminate\Support\Facades\DB;

class EloquentPollRepository implements PollRepositoryInterface
{
    public function shortCodeExists(string $shortCode): bool
    {
        return Poll::query()->where('short_code', $shortCode)->exists();
    }

    public function create(string $title, array $options, string $shortCode): Poll
    {
        return DB::transaction(function () use ($title, $options, $shortCode): Poll {
            $poll = Poll::query()->create([
                'title' => $title,
                'short_code' => $shortCode,
            ]);

            $poll->options()->createMany(
                array_map(
                    static fn (string $text): array => ['text' => $text],
                    $options,
                ),
            );

            return $poll->fresh(['options']);
        });
    }

    public function findByShortCode(string $shortCode): ?Poll
    {
        return Poll::query()
            ->where('short_code', $shortCode)
            ->with(['options.votes'])
            ->first();
    }
}

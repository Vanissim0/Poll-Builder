<?php

namespace App\Infrastructure\Persistence\Polls;

use App\Domain\Polls\Contracts\VoteRepositoryInterface;
use App\Models\Poll;
use App\Models\Vote;
use Illuminate\Database\QueryException;

class EloquentVoteRepository implements VoteRepositoryInterface
{
    public function hasVoted(Poll $poll, string $ipAddress): bool
    {
        return Vote::query()
            ->where('poll_id', $poll->id)
            ->where('ip_address', $ipAddress)
            ->exists();
    }

    public function create(Poll $poll, int $optionId, string $ipAddress): void
    {
        try {
            Vote::query()->create([
                'poll_id' => $poll->id,
                'option_id' => $optionId,
                'ip_address' => $ipAddress,
            ]);
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() === '23000') {
                throw new \App\Domain\Polls\Exceptions\AlreadyVotedException();
            }

            throw $exception;
        }
    }
}

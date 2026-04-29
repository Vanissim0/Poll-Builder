<?php

namespace App\Application\Polls\UseCases;

use App\Domain\Polls\Contracts\PollRepositoryInterface;
use App\Domain\Polls\Contracts\VoteRepositoryInterface;
use App\Domain\Polls\Exceptions\AlreadyVotedException;
use App\Domain\Polls\Exceptions\InvalidPollOptionException;
use App\Domain\Polls\Exceptions\PollNotFoundException;
use App\Models\Poll;
use Illuminate\Support\Facades\DB;

class VotePollAction
{
    public function __construct(
        private readonly PollRepositoryInterface $pollRepository,
        private readonly VoteRepositoryInterface $voteRepository,
    ) {
    }

    public function execute(string $shortCode, int $optionId, string $ipAddress): Poll
    {
        return DB::transaction(function () use ($shortCode, $optionId, $ipAddress): Poll {
            $poll = $this->pollRepository->findByShortCode($shortCode);

            if (! $poll) {
                throw new PollNotFoundException();
            }

            if ($this->voteRepository->hasVoted($poll, $ipAddress)) {
                throw new AlreadyVotedException();
            }

            $option = $poll->options()->whereKey($optionId)->first();

            if (! $option) {
                throw new InvalidPollOptionException();
            }

            $this->voteRepository->create($poll, $option->id, $ipAddress);

            return $poll->fresh(['options.votes']);
        });
    }
}

<?php

namespace App\Application\Polls\UseCases;

use App\Domain\Polls\Contracts\PollRepositoryInterface;
use App\Domain\Polls\Contracts\VoteRepositoryInterface;
use App\Domain\Polls\Exceptions\PollNotFoundException;
use App\Models\Poll;

class GetPollAction
{
    public function __construct(
        private readonly PollRepositoryInterface $pollRepository,
        private readonly VoteRepositoryInterface $voteRepository,
    ) {
    }

    public function execute(string $shortCode, string $ipAddress): array
    {
        $poll = $this->pollRepository->findByShortCode($shortCode);

        if (! $poll) {
            throw new PollNotFoundException();
        }

        return [
            'poll' => $poll,
            'has_voted' => $this->voteRepository->hasVoted($poll, $ipAddress),
        ];
    }
}

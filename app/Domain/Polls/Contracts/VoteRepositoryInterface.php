<?php

namespace App\Domain\Polls\Contracts;

use App\Models\Poll;

interface VoteRepositoryInterface
{
    public function hasVoted(Poll $poll, string $ipAddress): bool;

    public function create(Poll $poll, int $optionId, string $ipAddress): void;
}

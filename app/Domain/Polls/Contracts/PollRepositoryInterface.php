<?php

namespace App\Domain\Polls\Contracts;

use App\Models\Poll;

interface PollRepositoryInterface
{
    public function shortCodeExists(string $shortCode): bool;

    public function create(string $title, array $options, string $shortCode): Poll;

    public function findByShortCode(string $shortCode): ?Poll;
}

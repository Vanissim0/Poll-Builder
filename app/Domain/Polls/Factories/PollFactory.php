<?php

namespace App\Domain\Polls\Factories;

use App\Domain\Polls\Contracts\PollCodeGeneratorInterface;
use App\Domain\Polls\Contracts\PollRepositoryInterface;
use App\Models\Poll;

class PollFactory
{
    public function __construct(
        private readonly PollRepositoryInterface $pollRepository,
        private readonly PollCodeGeneratorInterface $codeGenerator,
    ) {
    }

    public function create(string $title, array $optionsArray): Poll
    {
        return $this->pollRepository->create(
            title: $title,
            options: $optionsArray,
            shortCode: $this->generateUniqueCode(),
        );
    }

    public function generateUniqueCode(): string
    {
        do {
            $shortCode = $this->codeGenerator->generate();
        } while ($this->pollRepository->shortCodeExists($shortCode));

        return $shortCode;
    }
}

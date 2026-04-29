<?php

namespace App\Application\Polls\UseCases;

use App\Domain\Polls\Factories\PollFactory;
use App\Models\Poll;

class CreatePollAction
{
    public function __construct(
        private readonly PollFactory $pollFactory,
    ) {
    }

    public function execute(string $title, array $options): Poll
    {
        $normalizedOptions = array_values(
            array_map(
                static fn (string $option): string => trim($option),
                $options,
            ),
        );

        return $this->pollFactory->create(trim($title), $normalizedOptions);
    }
}

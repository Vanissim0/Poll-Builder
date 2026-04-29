<?php

namespace App\Domain\Polls\Contracts;

interface PollCodeGeneratorInterface
{
    public function generate(): string;
}

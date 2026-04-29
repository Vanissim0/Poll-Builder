<?php

namespace App\Domain\Polls\Services;

use App\Domain\Polls\Contracts\PollCodeGeneratorInterface;

class RandomPollCodeGenerator implements PollCodeGeneratorInterface
{
    private const ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';

    public function generate(): string
    {
        $code = '';
        $maxIndex = strlen(self::ALPHABET) - 1;

        for ($i = 0; $i < 6; $i++) {
            $code .= self::ALPHABET[random_int(0, $maxIndex)];
        }

        return $code;
    }
}

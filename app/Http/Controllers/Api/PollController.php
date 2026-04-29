<?php

namespace App\Http\Controllers\Api;

use App\Application\Polls\UseCases\CreatePollAction;
use App\Application\Polls\UseCases\GetPollAction;
use App\Application\Polls\UseCases\VotePollAction;
use App\Domain\Polls\Exceptions\AlreadyVotedException;
use App\Domain\Polls\Exceptions\InvalidPollOptionException;
use App\Domain\Polls\Exceptions\PollNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePollRequest;
use App\Http\Requests\VotePollRequest;
use App\Models\Poll;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class PollController extends Controller
{
    public function store(CreatePollRequest $request, CreatePollAction $action): JsonResponse
    {
        $poll = $action->execute(
            title: $request->validated('title'),
            options: $request->validated('options'),
        );

        return response()->json([
            'short_code' => $poll->short_code,
        ], Response::HTTP_CREATED);
    }

    public function show(string $shortCode, GetPollAction $action): JsonResponse
    {
        try {
            $payload = $action->execute($shortCode, request()->ip() ?? '127.0.0.1');
        } catch (PollNotFoundException) {
            abort(Response::HTTP_NOT_FOUND, 'Poll not found.');
        }

        /** @var Poll $poll */
        $poll = $payload['poll'];
        $hasVoted = $payload['has_voted'];

        return response()->json([
            'poll' => [
                'title' => $poll->title,
                'short_code' => $poll->short_code,
                'options' => $poll->options
                    ->map(fn ($option): array => [
                        'id' => $option->id,
                        'text' => $option->text,
                    ])
                    ->all(),
            ],
            'has_voted' => $hasVoted,
            'results' => $hasVoted ? $this->formatResults($poll) : null,
        ]);
    }

    public function vote(string $shortCode, VotePollRequest $request, VotePollAction $action): JsonResponse
    {
        try {
            $poll = $action->execute(
                shortCode: $shortCode,
                optionId: (int) $request->validated('option_id'),
                ipAddress: $request->ip() ?? '127.0.0.1',
            );
        } catch (PollNotFoundException) {
            abort(Response::HTTP_NOT_FOUND, 'Poll not found.');
        } catch (AlreadyVotedException) {
            return response()->json([
                'message' => 'You have already voted in this poll.',
            ], Response::HTTP_CONFLICT);
        } catch (InvalidPollOptionException) {
            return response()->json([
                'message' => 'Selected option is invalid.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'has_voted' => true,
            'results' => $this->formatResults($poll),
        ]);
    }

    private function formatResults(Poll $poll): array
    {
        return $poll->options
            ->map(fn ($option): array => [
                'option_id' => $option->id,
                'option' => $option->text,
                'count' => $option->votes->count(),
            ])
            ->all();
    }
}

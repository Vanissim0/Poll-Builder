<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PollApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_poll_and_returns_short_code(): void
    {
        $response = $this->postJson('/api/polls', [
            'title' => 'Любимый язык для backend-разработки',
            'options' => ['PHP', 'Go'],
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure(['short_code']);

        $this->assertDatabaseHas('polls', [
            'title' => 'Любимый язык для backend-разработки',
        ]);
        $this->assertDatabaseCount('options', 2);
    }

    public function test_it_returns_results_after_vote_and_blocks_second_vote_from_same_ip(): void
    {
        $createResponse = $this->postJson('/api/polls', [
            'title' => 'Какой фронтенд-фреймворк выбрать',
            'options' => ['Vue', 'React', 'Svelte'],
        ]);

        $shortCode = $createResponse->json('short_code');

        $pollResponse = $this->getJson("/api/polls/{$shortCode}");
        $optionId = $pollResponse->json('poll.options.0.id');

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->postJson("/api/polls/{$shortCode}/vote", [
                'option_id' => $optionId,
            ])
            ->assertOk()
            ->assertJsonPath('has_voted', true)
            ->assertJsonCount(3, 'results')
            ->assertJsonPath('results.0.count', 1);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->postJson("/api/polls/{$shortCode}/vote", [
                'option_id' => $optionId,
            ])
            ->assertConflict();

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->getJson("/api/polls/{$shortCode}")
            ->assertOk()
            ->assertJsonPath('has_voted', true)
            ->assertJsonPath('results.0.count', 1);
    }
}

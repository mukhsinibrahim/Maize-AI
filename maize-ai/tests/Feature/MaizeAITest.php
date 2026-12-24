<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MaizeAITest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_pages_render_expected_content_without_clutter(): void
    {
        foreach (['/', '/maize-ai'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk()
                ->assertSee('Tanzania Maize AI')
                ->assertSee('Maize farming,')
                ->assertSee('powered by AI')
                ->assertSee('New Chat')
                ->assertSee('Ask your maize farming question...')
                ->assertSee('maize_ai_conversation_uuid')
                ->assertDontSee('Pricing')
                ->assertDontSee('Book a Demo')
                ->assertDontSee('Sign Up');
        }

        $this->assertDatabaseCount('maize_conversations', 0);
    }

    public function test_ask_creates_conversation_and_sends_gemini_payload(): void
    {
        config(['services.gemini.key' => 'fake-test-key']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [
                        ['content' => ['parts' => [['text' => 'Plant at the start of the rains.']]]],
                    ],
                ])
                ->push([
                    'candidates' => [
                        ['content' => ['parts' => [
                            ['thought' => true, 'text' => 'Internal reasoning...'],
                            ['text' => 'In Dodoma, '],
                            ['text' => 'choose drought-tolerant varieties.'],
                        ]]],
                    ],
                ]),
        ]);

        $first = $this->postJson('/api/maize/ask', [
            'question' => 'When should I plant maize in Iringa?',
        ]);

        $first->assertOk()
            ->assertJson([
                'success' => true,
                'question' => 'When should I plant maize in Iringa?',
                'answer' => 'Plant at the start of the rains.',
            ]);

        $uuid = $first->json('conversation_uuid');
        $this->assertNotEmpty($uuid);

        $second = $this->postJson('/api/maize/ask', [
            'question' => 'And in Dodoma?',
            'conversation_uuid' => $uuid,
        ]);

        $second->assertOk()
            ->assertJson([
                'success' => true,
                'conversation_uuid' => $uuid,
                'question' => 'And in Dodoma?',
                'answer' => 'In Dodoma, choose drought-tolerant varieties.',
            ]);

        Http::assertSentCount(2);
        Http::assertSent(function (Request $request) {
            $body = $request->data();

            return str_ends_with($request->url(), '/' . config('services.gemini.model') . ':generateContent')
                && ! str_contains($request->url(), 'fake-test-key')
                && $request->hasHeader('x-goog-api-key', 'fake-test-key')
                && isset($body['system_instruction']['parts'][0]['text'])
                && ($body['generationConfig']['maxOutputTokens'] ?? null) === 2048
                && count($body['contents']) === 3
                && $body['contents'][0]['role'] === 'user'
                && $body['contents'][1]['role'] === 'model'
                && $body['contents'][2]['role'] === 'user';
        });
    }

    public function test_history_returns_chronological_messages_and_404_for_unknown_uuid(): void
    {
        config(['services.gemini.key' => 'fake-test-key']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Scout your field early for fall armyworm.']]]],
                ],
            ]),
        ]);

        $ask = $this->postJson('/api/maize/ask', [
            'question' => 'How do I spot fall armyworm?',
        ])->assertOk();

        $uuid = $ask->json('conversation_uuid');

        $this->getJson("/api/maize/history/{$uuid}")
            ->assertOk()
            ->assertJson([
                'success' => true,
                'conversation_uuid' => $uuid,
            ])
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.0.role', 'user')
            ->assertJsonPath('messages.0.message', 'How do I spot fall armyworm?')
            ->assertJsonPath('messages.1.role', 'assistant')
            ->assertJsonPath('messages.1.message', 'Scout your field early for fall armyworm.');

        $this->getJson('/api/maize/history/00000000-0000-4000-8000-000000000000')
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_ask_validation_rejects_short_question_and_unknown_conversation_uuid(): void
    {
        $this->postJson('/api/maize/ask', [
            'question' => 'x',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['question']);

        $this->postJson('/api/maize/ask', [
            'question' => 'When should I harvest maize?',
            'conversation_uuid' => '00000000-0000-4000-8000-000000000000',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['conversation_uuid']);
    }

    public function test_conversations_are_isolated_per_browser_session_and_new_chat_resets_session(): void
    {
        config(['services.gemini.key' => 'fake-test-key']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [
                        ['content' => ['parts' => [['text' => 'Answer for device 1.']]]],
                    ],
                ])
                ->push([
                    'candidates' => [
                        ['content' => ['parts' => [['text' => 'Answer for device 2.']]]],
                    ],
                ])
                ->push([
                    'candidates' => [
                        ['content' => ['parts' => [['text' => 'Answer after new chat.']]]],
                    ],
                ]),
        ]);

        // Device 1 starts a conversation.
        $device1 = $this->postJson('/api/maize/ask', [
            'question' => 'Best maize variety for Arusha?',
        ])->assertOk();

        $uuid1 = $device1->json('conversation_uuid');
        $this->assertDatabaseCount('maize_conversations', 1);

        // Simulate a new device / browser with a fresh empty session.
        $this->app['session']->flush();

        $this->get('/')
            ->assertOk()
            ->assertDontSee($uuid1);
        $this->assertDatabaseCount('maize_conversations', 1);

        // Device 2 cannot read or append to Device 1's conversation.
        $this->getJson("/api/maize/history/{$uuid1}")
            ->assertStatus(404)
            ->assertJson(['success' => false]);

        $this->postJson('/api/maize/ask', [
            'question' => 'Trying to hijack device 1 conversation',
            'conversation_uuid' => $uuid1,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['conversation_uuid']);

        // Device 2 starts its own independent conversation.
        $device2 = $this->postJson('/api/maize/ask', [
            'question' => 'Planting season in Dodoma?',
        ])->assertOk();

        $uuid2 = $device2->json('conversation_uuid');
        $this->assertNotSame($uuid1, $uuid2);
        $this->assertDatabaseCount('maize_conversations', 2);

        // Clicking "+ New Chat" clears the active session conversation without deleting saved rows.
        $this->postJson('/api/maize/new')
            ->assertOk()
            ->assertJson(['success' => true, 'conversation_uuid' => null]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee($uuid2);

        $afterReset = $this->postJson('/api/maize/ask', [
            'question' => 'How do I dry harvested maize?',
        ])->assertOk();

        $uuid3 = $afterReset->json('conversation_uuid');
        $this->assertNotSame($uuid1, $uuid3);
        $this->assertNotSame($uuid2, $uuid3);

        // All conversations and messages remain persisted in the database.
        $this->assertDatabaseCount('maize_conversations', 3);
        $this->assertDatabaseCount('maize_messages', 6);
    }
}

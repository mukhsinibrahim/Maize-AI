<?php

namespace Tests\Feature;

use App\Http\Controllers\MaizeAIController;
use App\Models\MaizeConversation;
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
                ->assertSee('No saved chats on this device yet.')
                ->assertCookie(MaizeAIController::CLIENT_TOKEN_COOKIE)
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

    public function test_per_device_sidebar_switching_cookie_persistence_incognito_isolation_and_delete(): void
    {
        config(['services.gemini.key' => 'fake-test-key']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push(['candidates' => [['content' => ['parts' => [['text' => 'Arusha Masika answer.']]]]]])
                ->push(['candidates' => [['content' => ['parts' => [['text' => 'Dodoma drought answer.']]]]]])
                ->push(['candidates' => [['content' => ['parts' => [['text' => 'Follow-up in Arusha.']]]]]]),
        ]);

        // Device 1 starts Conversation 1.
        $conv1Res = $this->postJson('/api/maize/ask', [
            'question' => 'Best maize variety for Arusha highlands?',
        ])->assertOk();

        $uuid1 = $conv1Res->json('conversation_uuid');
        $clientToken1 = MaizeConversation::where('uuid', $uuid1)->value('client_token');
        $this->assertNotEmpty($clientToken1);

        // Device 1 clicks "+ New Chat" and starts Conversation 2.
        $this->postJson('/api/maize/new')
            ->assertOk()
            ->assertJson(['success' => true, 'conversation_uuid' => null]);

        $conv2Res = $this->postJson('/api/maize/ask', [
            'question' => 'Planting season in Dodoma central zone?',
        ])->assertOk();

        $uuid2 = $conv2Res->json('conversation_uuid');
        $this->assertNotSame($uuid1, $uuid2);
        $this->assertSame($clientToken1, MaizeConversation::where('uuid', $uuid2)->value('client_token'));

        // Device 1 lists both conversations newest-first and switches back to Conversation 1.
        $this->getJson('/api/maize/conversations')
            ->assertOk()
            ->assertJsonCount(2, 'conversations')
            ->assertJsonPath('conversations.0.uuid', $uuid2)
            ->assertJsonPath('conversations.1.uuid', $uuid1);

        $this->getJson("/api/maize/conversations/{$uuid1}")
            ->assertOk()
            ->assertJsonPath('conversation_uuid', $uuid1)
            ->assertJsonPath('messages.0.message', 'Best maize variety for Arusha highlands?');

        // Follow-up in Conversation 1 appends to Conversation 1 (still owned by Device 1).
        $this->postJson('/api/maize/ask', [
            'question' => 'And spacing there?',
            'conversation_uuid' => $uuid1,
        ])->assertOk()->assertJsonPath('conversation_uuid', $uuid1);

        // Even after Device 1's Laravel session expires, its HttpOnly client_token cookie restores its sidebar.
        $this->app['session']->flush();
        $this->withCookie(MaizeAIController::CLIENT_TOKEN_COOKIE, $clientToken1);
        $this->get('/')
            ->assertOk()
            ->assertSee($uuid1)
            ->assertSee($uuid2);

        // Incognito window (fresh session, no maize_client_token cookie) sees an empty sidebar.
        $this->app['session']->flush();
        $this->defaultCookies = [];
        $this->unencryptedCookies = [];

        $this->get('/')
            ->assertOk()
            ->assertSee('No saved chats on this device yet.')
            ->assertDontSee($uuid1)
            ->assertDontSee($uuid2);

        $this->getJson('/api/maize/conversations')
            ->assertOk()
            ->assertJsonCount(0, 'conversations');

        $this->getJson("/api/maize/conversations/{$uuid1}")->assertStatus(404);
        $this->deleteJson("/api/maize/conversations/{$uuid1}")->assertStatus(404);
        $this->postJson('/api/maize/ask', [
            'question' => 'Trying to hijack device 1 chat',
            'conversation_uuid' => $uuid1,
        ])->assertStatus(422)->assertJsonValidationErrors(['conversation_uuid']);

        // Device 1 deletes Conversation 1 while keeping Conversation 2 intact.
        $this->app['session']->flush();
        $this->withCredentials()
            ->withCookie(MaizeAIController::CLIENT_TOKEN_COOKIE, $clientToken1)
            ->deleteJson("/api/maize/conversations/{$uuid1}")
            ->assertOk()
            ->assertJson(['success' => true, 'deleted_uuid' => $uuid1]);

        $this->assertDatabaseMissing('maize_conversations', ['uuid' => $uuid1]);
        $this->assertDatabaseHas('maize_conversations', ['uuid' => $uuid2]);
        $this->assertDatabaseCount('maize_conversations', 1);
    }
}

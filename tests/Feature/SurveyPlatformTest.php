<?php

namespace Tests\Feature;

use App\Models\SurveyForm;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class SurveyPlatformTest extends TestCase
{
    use RefreshDatabase;

    private function sampleQuestions(): array
    {
        return [
            [
                'id' => 'q1',
                'type' => 'short_text',
                'label' => 'Tu comentario',
                'required' => true,
            ],
            [
                'id' => 'q2',
                'type' => 'single_choice',
                'label' => 'Calificación',
                'required' => true,
                'options' => ['Buena', 'Regular', 'Mala'],
            ],
            [
                'id' => 'q3',
                'type' => 'scale',
                'label' => 'Recomendación',
                'required' => false,
                'scale_min' => 1,
                'scale_max' => 5,
            ],
        ];
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Usuario Test',
            'email' => uniqid('user_', true) . '@example.com',
            'password' => 'password123',
        ]);
    }

    public function test_user_cannot_access_or_modify_another_users_survey(): void
    {
        $owner = $this->createUser();
        $other = $this->createUser();

        $survey = SurveyForm::create([
            'user_id' => $owner->id,
            'public_token' => str_repeat('a', 24),
            'title' => 'Encuesta privada',
            'status' => SurveyForm::STATUS_DRAFT,
            'questions_json' => $this->sampleQuestions(),
            'expires_at' => now()->addDays(10),
            'delete_at' => now()->addDays(17),
        ]);

        $this->actingAs($other)
            ->getJson("/my-surveys/{$survey->id}")
            ->assertForbidden();

        $this->actingAs($other)
            ->patchJson("/my-surveys/{$survey->id}", ['title' => 'Hackeado'])
            ->assertForbidden();

        $this->actingAs($other)
            ->deleteJson("/my-surveys/{$survey->id}")
            ->assertForbidden();

        $this->actingAs($other)
            ->getJson("/my-surveys/{$survey->id}/summary")
            ->assertForbidden();

        $this->actingAs($other)
            ->get("/my-surveys/{$survey->id}/export")
            ->assertForbidden();
    }

    public function test_server_enforces_active_survey_limit(): void
    {
        $owner = $this->createUser();
        $max = (int) config('survey.max_active_surveys_per_user');

        for ($i = 0; $i < $max; $i++) {
            SurveyForm::create([
                'user_id' => $owner->id,
                'public_token' => str_pad((string) $i, 24, 'x'),
                'title' => "Activa {$i}",
                'status' => SurveyForm::STATUS_PUBLISHED,
                'questions_json' => $this->sampleQuestions(),
                'expires_at' => now()->addDays(5),
                'delete_at' => now()->addDays(12),
            ]);
        }

        $draft = SurveyForm::create([
            'user_id' => $owner->id,
            'public_token' => str_repeat('z', 24),
            'title' => 'Borrador extra',
            'status' => SurveyForm::STATUS_DRAFT,
            'questions_json' => $this->sampleQuestions(),
        ]);

        $this->actingAs($owner)
            ->postJson("/my-surveys/{$draft->id}/publish")
            ->assertUnprocessable();
    }

    public function test_anonymous_submission_updates_summary_and_blocks_duplicates(): void
    {
        $owner = $this->createUser();
        $survey = SurveyForm::create([
            'user_id' => $owner->id,
            'public_token' => 'tok_' . str_repeat('b', 20),
            'title' => 'Satisfacción',
            'status' => SurveyForm::STATUS_PUBLISHED,
            'questions_json' => $this->sampleQuestions(),
            'summary_json' => [],
            'expires_at' => now()->addDays(7),
            'delete_at' => now()->addDays(14),
        ]);

        $payload = [
            'form_token' => Crypt::encryptString((string) (time() - 10)),
            'submission_token' => 'sub_unique_token_123',
            'website' => '',
            'answers' => [
                'q1' => 'Excelente servicio',
                'q2' => 'Buena',
                'q3' => 5,
            ],
        ];

        $this->postJson("/f/{$survey->public_token}", $payload)
            ->assertCreated();

        $survey->refresh();
        $this->assertSame(1, $survey->responses_count);
        $this->assertSame(1, $survey->summary_json['q2']['options']['Buena']);

        // Reenvío accidental con el mismo submission_token
        $this->postJson("/f/{$survey->public_token}", $payload)
            ->assertStatus(409);

        // Honeypot lleno debe rechazarse
        $payload['submission_token'] = 'sub_unique_token_456';
        $payload['website'] = 'http://spam.example';
        $this->postJson("/f/{$survey->public_token}", $payload)
            ->assertUnprocessable();
    }

    public function test_purge_command_expires_and_deletes_old_surveys(): void
    {
        $owner = $this->createUser();

        $expired = SurveyForm::create([
            'user_id' => $owner->id,
            'public_token' => str_repeat('e', 24),
            'title' => 'Vencida ayer',
            'status' => SurveyForm::STATUS_PUBLISHED,
            'questions_json' => $this->sampleQuestions(),
            'expires_at' => now()->subDay(),
            'delete_at' => now()->addDays(6),
        ]);

        $toDelete = SurveyForm::create([
            'user_id' => $owner->id,
            'public_token' => str_repeat('d', 24),
            'title' => 'Para borrar',
            'status' => SurveyForm::STATUS_EXPIRED,
            'questions_json' => $this->sampleQuestions(),
            'expires_at' => now()->subDays(8),
            'delete_at' => now()->subDay(),
        ]);

        SurveyResponse::create([
            'survey_id' => $toDelete->id,
            'answers_json' => ['q1' => 'Hola'],
            'created_at' => now()->subDays(9),
        ]);

        $this->artisan('surveys:purge-expired')->assertSuccessful();

        $this->assertSame(SurveyForm::STATUS_EXPIRED, $expired->refresh()->status);
        $this->assertNull(SurveyForm::find($toDelete->id));
        $this->assertSame(0, SurveyResponse::where('survey_id', $toDelete->id)->count());
    }
}

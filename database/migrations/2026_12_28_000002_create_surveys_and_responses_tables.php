<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('public_token', 32)->unique();
            $table->string('title', 150);
            $table->string('description', 500)->nullable();
            $table->string('status', 16)->default('draft'); // draft, published, closed, expired
            $table->json('questions_json');
            $table->json('summary_json')->nullable();
            $table->unsignedInteger('responses_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('delete_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status'], 'surveys_user_status_idx');
            $table->index('delete_at', 'surveys_delete_at_idx');
        });

        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_id')->constrained('surveys')->cascadeOnDelete();
            $table->string('submission_hash', 64)->nullable();
            $table->json('answers_json');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['survey_id', 'id'], 'responses_survey_id_idx');
            $table->unique(['survey_id', 'submission_hash'], 'responses_survey_hash_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('surveys');
    }
};

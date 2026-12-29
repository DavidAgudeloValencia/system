<?php

namespace App\Policies;

use App\Models\SurveyForm;
use App\Models\User;

class SurveyFormPolicy
{
    public function view(User $user, SurveyForm $survey): bool
    {
        return $survey->user_id === $user->id;
    }

    public function update(User $user, SurveyForm $survey): bool
    {
        return $survey->user_id === $user->id;
    }

    public function delete(User $user, SurveyForm $survey): bool
    {
        return $survey->user_id === $user->id;
    }

    public function publish(User $user, SurveyForm $survey): bool
    {
        return $survey->user_id === $user->id;
    }

    public function close(User $user, SurveyForm $survey): bool
    {
        return $survey->user_id === $user->id;
    }

    public function duplicate(User $user, SurveyForm $survey): bool
    {
        return $survey->user_id === $user->id;
    }

    public function viewResponses(User $user, SurveyForm $survey): bool
    {
        return $survey->user_id === $user->id;
    }

    public function export(User $user, SurveyForm $survey): bool
    {
        return $survey->user_id === $user->id;
    }
}

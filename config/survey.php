<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Límites de encuestas (fuente única de verdad, validados en el servidor)
    |--------------------------------------------------------------------------
    */
    'max_active_surveys_per_user' => 10,
    'max_questions_per_survey' => 30,
    'max_options_per_question' => 10,
    'max_responses_per_survey' => 500,
    'max_short_text_length' => 200,
    'max_paragraph_length' => 1000,
    'max_duration_days' => 30,
    'grace_period_days' => 7,

    /*
    |--------------------------------------------------------------------------
    | Límites adicionales de seguridad y paginación
    |--------------------------------------------------------------------------
    */
    'max_title_length' => 150,
    'max_description_length' => 500,
    'max_question_label_length' => 250,
    'max_option_label_length' => 120,
    'min_scale_value' => 1,
    'max_scale_value' => 10,
    'responses_per_page' => 25,
    'surveys_per_page' => 15,
    'min_submit_seconds' => 2,
    'rate_limit_submit_per_min' => 10,
    'rate_limit_public_view_per_min' => 60,
    'public_cache_ttl_seconds' => 300,
    'max_payload_bytes' => 32768,
    'public_token_length' => 24,
];

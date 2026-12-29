<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('surveys:purge-expired')->hourly()->withoutOverlapping();

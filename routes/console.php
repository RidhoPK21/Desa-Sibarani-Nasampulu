<?php

use App\Models\ErrorLog;
use Illuminate\Support\Facades\Schedule;

// bersihkan token sanctum kedaluwarsa, audit log > 365 hari, dan error log lama
Schedule::command('sanctum:prune-expired --hours=24')->daily();
Schedule::command('activitylog:clean')->weekly();
Schedule::command('model:prune', ['--model' => [ErrorLog::class]])->daily();

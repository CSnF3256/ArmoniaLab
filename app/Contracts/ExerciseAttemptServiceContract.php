<?php

namespace App\Contracts;

use App\Models\Ejercicio;
use App\Models\Intento;
use App\Models\User;

interface ExerciseAttemptServiceContract
{
    public function record(
        User $user,
        Ejercicio $exercise,
        string $answer,
        bool $isCorrect,
        ?int $timeSeconds = null,
    ): Intento;
}

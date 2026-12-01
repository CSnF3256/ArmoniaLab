<?php

namespace App\Contracts;

use App\Models\Ejercicio;

interface RecommendationProvider
{
    /** @return list<array{ejercicio: Ejercicio, motivo: string, leccion_titulo: string, curso_titulo: string}> */
    public function provide(array $weakSkills, int $limit = 4, bool $initialAssessment = false): array;
}

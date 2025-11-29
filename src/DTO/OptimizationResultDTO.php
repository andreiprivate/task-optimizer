<?php

namespace App\DTO;

class OptimizationResultDTO
{
    /**
     * @param AssignmentDTO[] $assignments
     * @param array<string, float> $perEmployeeSummary
     */
    public function __construct(
        public readonly array $assignments,
        public readonly float $totalPrice,
        public readonly float $makespan,
        public readonly array $perEmployeeSummary
    ) {
    }
}

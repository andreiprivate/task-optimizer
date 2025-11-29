<?php

namespace App\DTO;

class EmployeeDTO
{
    public function __construct(
        public readonly int $employeeId,
        public readonly int $skillLevel,
        public readonly float $hourlyRate
    ) {
    }
}

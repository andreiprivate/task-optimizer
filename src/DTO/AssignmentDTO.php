<?php

namespace App\DTO;

class AssignmentDTO
{
    public function __construct(
        public readonly int $taskId,
        public readonly int $employeeId
    ) {
    }
}

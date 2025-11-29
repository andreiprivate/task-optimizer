<?php

namespace App\DTO;

class TaskDTO
{
    public function __construct(
        public readonly int $taskId,
        public readonly int $skillLevel,
        public readonly int $estimation
    ) {
    }
}

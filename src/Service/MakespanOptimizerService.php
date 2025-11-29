<?php

namespace App\Service;

use App\DTO\AssignmentDTO;
use App\DTO\EmployeeDTO;
use App\DTO\OptimizationResultDTO;
use App\DTO\TaskDTO;

class MakespanOptimizerService
{
    /**
     * @param TaskDTO[] $tasks
     * @param EmployeeDTO[] $employees
     */
    public function optimize(array $tasks, array $employees): OptimizationResultDTO
    {
        usort($tasks, fn($a, $b) => $b->estimation <=> $a->estimation);

        // index employees by ID for instant O(1) lookup. This is a major performance gain.
        $employeeMap = [];
        foreach ($employees as $employee) {
            $employeeMap[$employee->employeeId] = $employee;
        }

        $assignments = [];
        $employeeLoads = array_fill_keys(array_map(fn($e) => $e->employeeId, $employees), 0);
        $totalPrice = 0;

        foreach ($tasks as $task) {
            $bestEmployeeId = null;
            $minLoad = INF;

            foreach ($employees as $employee) {
                if ($employee->skillLevel >= $task->skillLevel) {
                    if ($employeeLoads[$employee->employeeId] < $minLoad) {
                        $minLoad = $employeeLoads[$employee->employeeId];
                        $bestEmployeeId = $employee->employeeId;
                    }
                }
            }

            if ($bestEmployeeId === null) {
                throw new \RuntimeException("Infeasible instance: No eligible employee for task {$task->taskId}");
            }

            // 4. Assign task and update price and load immediately. This eliminates the second loop.
            $assignments[] = new AssignmentDTO($task->taskId, $bestEmployeeId);
            $employeeLoads[$bestEmployeeId] += $task->estimation;
            $totalPrice += $task->estimation * $employeeMap[$bestEmployeeId]->hourlyRate;
        }

        $makespan = empty($employeeLoads) ? 0 : max($employeeLoads);

        return new OptimizationResultDTO($assignments, $totalPrice, $makespan, $employeeLoads);
    }
}

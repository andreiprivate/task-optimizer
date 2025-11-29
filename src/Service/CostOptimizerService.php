<?php

namespace App\Service;

use App\DTO\AssignmentDTO;
use App\DTO\EmployeeDTO;
use App\DTO\OptimizationResultDTO;
use App\DTO\TaskDTO;

class CostOptimizerService
{
    /**
     * @param TaskDTO[] $tasks
     * @param EmployeeDTO[] $employees
     */
    public function optimize(array $tasks, array $employees): OptimizationResultDTO
    {
        $assignments = [];
        $employeeLoads = array_fill_keys(array_map(fn($e) => $e->employeeId, $employees), 0);
        $totalPrice = 0;

        // group employees by skill level and find the cheapest at each level.
        $cheapestPerSkill = [];
        foreach ($employees as $employee) {
            $skill = $employee->skillLevel;
            if (!isset($cheapestPerSkill[$skill]) || $employee->hourlyRate < $cheapestPerSkill[$skill]->hourlyRate) {
                $cheapestPerSkill[$skill] = $employee;
            }
        }
        ksort($cheapestPerSkill); // Sort by skill level ascending.

        // map where skillMap[S] holds the cheapest employee for skill level >= S.
        $skillMap = [];
        $maxSkill = empty($cheapestPerSkill) ? 0 : max(array_keys($cheapestPerSkill));
        $bestSoFar = null;
        for ($s = $maxSkill; $s >= 0; $s--) {
            if (isset($cheapestPerSkill[$s])) {
                if ($bestSoFar === null || $cheapestPerSkill[$s]->hourlyRate < $bestSoFar->hourlyRate) {
                    $bestSoFar = $cheapestPerSkill[$s];
                }
            }
            if ($bestSoFar !== null) {
                $skillMap[$s] = $bestSoFar;
            }
        }

        foreach ($tasks as $task) {
            $cheapestEmployee = $skillMap[$task->skillLevel] ?? null;
            if ($cheapestEmployee === null) {
                throw new \RuntimeException("Infeasible instance: No eligible employee for task {$task->taskId}");
            }

            $assignments[] = new AssignmentDTO($task->taskId, $cheapestEmployee->employeeId);
            $employeeLoads[$cheapestEmployee->employeeId] += $task->estimation;

            $totalPrice += $task->estimation * $cheapestEmployee->hourlyRate;
        }

        $makespan = empty($employeeLoads) ? 0 : max($employeeLoads);

        return new OptimizationResultDTO($assignments, $totalPrice, $makespan, $employeeLoads);
    }
}

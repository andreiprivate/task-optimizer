<?php

namespace App\Tests\Service;

use App\DTO\EmployeeDTO;
use App\DTO\TaskDTO;
use App\Service\MakespanOptimizerService;
use PHPUnit\Framework\TestCase;

class MakespanOptimizerServiceTest extends TestCase
{
    private MakespanOptimizerService $service;

    protected function setUp(): void
    {
        $this->service = new MakespanOptimizerService();
    }

    public function testInfeasibleInstance()
    {
        $this->expectException(\RuntimeException::class);
        $tasks = [new TaskDTO(1, 6, 10)];
        $employees = [new EmployeeDTO(1, 5, 10)];
        $this->service->optimize($tasks, $employees);
    }

    public function testOptimizeForMakespan()
    {
        $employees = [
            new EmployeeDTO(1, 5, 10),
            new EmployeeDTO(2, 5, 10),
        ];

        $tasks = [
            new TaskDTO(1, 4, 8),
            new TaskDTO(2, 4, 10),
            new TaskDTO(3, 4, 2),
        ];

        $result = $this->service->optimize($tasks, $employees);

        $this->assertEquals(10, $result->makespan);
        $this->assertEquals(10 * 10 + 8 * 10 + 2 * 10, $result->totalPrice);
        $this->assertEquals([1 => 10, 2 => 10], $result->perEmployeeSummary);
    }
    
    public function testLptAssignsLongestTaskFirst()
    {
        $employees = [
            new EmployeeDTO(1, 5, 10),
            new EmployeeDTO(2, 5, 10),
        ];
        $tasks = [
            new TaskDTO(1, 5, 1),
            new TaskDTO(2, 5, 100),
        ];

        $result = $this->service->optimize($tasks, $employees);
        
        // Longest task (100h) should be assigned first to an empty employee
        $longTaskAssignment = current(array_filter($result->assignments, fn($a) => $a->taskId === 2));
        $shortTaskAssignment = current(array_filter($result->assignments, fn($a) => $a->taskId === 1));

        // The other employee gets the short task
        $this->assertNotEquals($longTaskAssignment->employeeId, $shortTaskAssignment->employeeId);
        $this->assertEquals(100, $result->makespan);
    }
}

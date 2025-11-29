<?php

namespace App\Tests\Service;

use App\DTO\EmployeeDTO;
use App\DTO\TaskDTO;
use App\Service\CostOptimizerService;
use PHPUnit\Framework\TestCase;

class CostOptimizerServiceTest extends TestCase
{
    private CostOptimizerService $service;

    protected function setUp(): void
    {
        $this->service = new CostOptimizerService();
    }

    public function testInfeasibleInstance()
    {
        $this->expectException(\RuntimeException::class);
        $tasks = [new TaskDTO(1, 6, 10)];
        $employees = [new EmployeeDTO(1, 5, 10)];
        $this->service->optimize($tasks, $employees);
    }

    public function testOptimizeForCost()
    {
        $employees = [
            new EmployeeDTO(1, 5, 50),
            new EmployeeDTO(2, 3, 30),
        ];
        $tasks = [
            new TaskDTO(1, 4, 8), // E1 is cheaper
            new TaskDTO(2, 2, 4), // E2 is cheaper
        ];

        $result = $this->service->optimize($tasks, $employees);

        $this->assertCount(2, $result->assignments);
        $this->assertEquals(50 * 8 + 30 * 4, $result->totalPrice);
        $this->assertEquals(8, $result->makespan);
    }
    
    public function testCorrectAssignmentWithVaryingRates()
    {
        $employees = [
            new EmployeeDTO(1, 5, 10),
            new EmployeeDTO(2, 5, 100),
        ];
        $tasks = [new TaskDTO(1, 5, 10)];

        $result = $this->service->optimize($tasks, $employees);
        $this->assertEquals(1, $result->assignments[0]->employeeId);
        $this->assertEquals(100, $result->totalPrice);
    }
}

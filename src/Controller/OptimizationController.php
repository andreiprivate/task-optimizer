<?php

namespace App\Controller;

use App\Service\CostOptimizerService;
use App\Service\JsonLoaderService;
use App\Service\MakespanOptimizerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class OptimizationController extends AbstractController
{
    public function __construct(
        private readonly JsonLoaderService $loader,
        private readonly CostOptimizerService $costOptimizer,
        private readonly MakespanOptimizerService $makespanOptimizer
    ) {
    }

    #[Route('/optimize/cost', name: 'optimize_cost', methods: ['GET'])]
    public function optimizeCost(): JsonResponse
    {
        try {
            $tasks = $this->loader->loadTasks();
            $employees = $this->loader->loadEmployees();
            $result = $this->costOptimizer->optimize($tasks, $employees);
            return $this->json($result);
        } catch (\RuntimeException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }
    }

    #[Route('/optimize/makespan', name: 'optimize_makespan', methods: ['GET'])]
    public function optimizeMakespan(): JsonResponse
    {
        try {
            $tasks = $this->loader->loadTasks();
            $employees = $this->loader->loadEmployees();
            $result = $this->makespanOptimizer->optimize($tasks, $employees);
            return $this->json($result);
        } catch (\RuntimeException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }
    }
}

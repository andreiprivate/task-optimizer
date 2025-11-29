<?php

namespace App\Service;

use App\DTO\EmployeeDTO;
use App\DTO\TaskDTO;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Serializer\SerializerInterface;

class JsonLoaderService
{
    private string $projectDir;

    public function __construct(
        private readonly SerializerInterface $serializer,
        KernelInterface $kernel
    ) {
        $this->projectDir = $kernel->getProjectDir();
    }

    /**
     * @return EmployeeDTO[]
     */
    public function loadEmployees(): array
    {
        $json = file_get_contents($this->projectDir . '/employees.json');
        return $this->serializer->deserialize($json, EmployeeDTO::class . '[]', 'json');
    }

    /**
     * @return TaskDTO[]
     */
    public function loadTasks(): array
    {
        $json = file_get_contents($this->projectDir . '/tasks.json');
        return $this->serializer->deserialize($json, TaskDTO::class . '[]', 'json');
    }
}

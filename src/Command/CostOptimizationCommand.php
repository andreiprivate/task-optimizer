<?php

namespace App\Command;

use App\Service\CostOptimizerService;
use App\Service\JsonLoaderService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Serializer\SerializerInterface;

#[AsCommand(name: 'app:optimize:cost')]
class CostOptimizationCommand extends Command
{
    public function __construct(
        private readonly JsonLoaderService $loader,
        private readonly CostOptimizerService $optimizer,
        private readonly SerializerInterface $serializer
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        $this->setDescription('Optimizes task assignment for minimum cost.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        try {
            $tasks = $this->loader->loadTasks();
            $employees = $this->loader->loadEmployees();
            $result = $this->optimizer->optimize($tasks, $employees);

            $json = $this->serializer->serialize($result, 'json', ['json_encode_options' => JSON_PRETTY_PRINT]);
            $io->writeln($json);

            return Command::SUCCESS;
        } catch (\RuntimeException $e) {
            $io->error($e->getMessage());
            return Command::FAILURE;
        }
    }
}

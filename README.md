# Task Optimizer

A Symfony project to optimize task assignment.

## Description

This project is a Symfony console application that provides tools to optimize the assignment of tasks to employees based on different strategies. It reads task and employee data from JSON files and calculates the optimal assignment.

## Features

*   **Cost Optimization:** Assigns tasks to employees to minimize the total cost.
*   **Makespan Optimization:** Assigns tasks to employees to minimize the total time required to complete all tasks (makespan).

## Installation

1.  **Build and start the Docker containers:**
    ```bash
    docker-compose up -d --build
    ```

2.  **Install dependencies:**
    ```bash
    docker-compose exec app composer install
    ```

## Usage

### With Docker

#### Cost Optimization

To run the cost optimization, use the following command:

```bash
docker-compose exec app php bin/console app:optimize:cost
```

This command will output the optimal task assignments to minimize cost, along with the total cost.

#### Makespan Optimization

To run the makespan optimization, use the following command:

```bash
docker-compose exec app php bin/console app:optimize:makespan
```

This command will output the optimal task assignments to minimize the makespan, along with the total time.

### Input Files

The application uses the following JSON files for input:

*   `employees.json`: Contains a list of employees and their properties.
*   `tasks.json`: Contains a list of tasks and their properties.

Make sure these files are present in the root of the project.

## Dependencies

*   PHP >= 8.2
*   Symfony Components (Console, Dotenv, FrameworkBundle, etc.)
*   Docker 

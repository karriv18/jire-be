<?php

namespace App\Services\Task;
use App\Repositories\Task\TaskRepository;

class TaskService
{

    public function __construct(
        private readonly TaskRepository $task_repository
    ) {
    }

    public function create($task_data)
    {
        return $this->task_repository->create($task_data);
    }

    public function update($id, $data)
    {
        return $this->task_repository->update($id, $data);
    }

    public function getAll()
    {
        return $this->task_repository->getAll();
    }

    public function getById($id)
    {
        return $this->task_repository->getById($id);
    }

    public function getByEmployeeId($id)
    {
        return $this->task_repository->getByEmployeeId($id);
    }

    public function getTasksBySprintIdListing($id)
    {
        return $this->task_repository->getTasksBySprintIdListing($id);
    }

    public function deactivateTask($id)
    {
        return $this->task_repository->deactivateTask($id);
    }

    public function count()
    {
        return $this->task_repository->count();
    }
}
?>
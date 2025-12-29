<?php

namespace App\Services\Sprint;
use App\Repositories\Sprint\SprintRepository;
use App\Models\Sprint;
use Exception;

class SprintService
{

    public function __construct(
        private readonly SprintRepository $sprint_repository
    ) {
    }

    public function create($sprint_data): Sprint
    {
        return $this->sprint_repository->create($sprint_data);
    }

    public function update($sprint_data, $id)
    {
        return $this->sprint_repository->update($sprint_data, $id);
    }

    public function getAll()
    {
        return $this->sprint_repository->getAll();
    }

    public function getById($id)
    {
        return $this->sprint_repository->getById($id);
    }
}
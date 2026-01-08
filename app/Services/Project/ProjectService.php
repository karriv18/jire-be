<?php

namespace App\Services\Project;
use App\Repositories\Project\ProjectRepository;

class ProjectService
{
    
    public function __construct(
        private readonly ProjectRepository $project_repository        
    )
    {
    }

    public function create($data)
    {
        return $this->project_repository->create($data); 
    }

    public function update($id, $data)
    {
        return $this->project_repository->update($id, $data);
    }

    public function getByStatus($status)
    {
        return $this->project_repository->getByStatus($status);
    }

    public function getAll()
    {
        return $this->project_repository->getAll();
    }

    public function getById($id)
    {
        return $this->project_repository->getById($id);
    }

    public function deactivateProject($id)
    {
        return $this->project_repository->deactivateProject($id);
    }

    public function count()
    {
        return $this->project_repository->count();
    }
}
?>
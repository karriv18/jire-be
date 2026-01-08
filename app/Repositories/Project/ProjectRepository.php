<?php 

namespace App\Repositories\Project;
use App\Models\Project;
use App\Repositories\BaseRepository;

class ProjectRepository extends BaseRepository
{

    public function __construct(Project $project)
    {
        parent::__construct($project);
    }

    public function create($project)
    {
        return $this->model->create($project);
    }

    public function update($id, array $data)
    {
        $project = $this->model->find($id);

        $project->update($data);

        return $project->fresh();
    }

    public function getByStatus($status)
    {
        return $this->model->where('status', '=', $status)->count();
    }

    public function getAll()
    {
        return $this->model->where('is_active', true)->orderBy('id', 'asc')->get();
    }

    public function getById($id)
    {
        return $this->model->where('id', $id)->where('is_active', true)->get();
    }

    public function deactivateProject($id)
    {
        $project = $this->model->where('id', '=', $id)->first();

        $project->is_active = false;

        $project->save();

        return $project;
    }

    public function count()
    {
        return $this->model::count();
    }
}
?>
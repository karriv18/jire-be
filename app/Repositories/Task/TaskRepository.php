<?php 

namespace App\Repositories\Task; 
use App\Models\Task;
use App\Repositories\BaseRepository;

class TaskRepository extends BaseRepository
{

    public function __construct(Task $task)
    {
        parent::__construct($task);
    }

    public function create($task)
    {
        return $this->model->create($task);
    }

    public function update($id, array $data)
    {
        $task = $this->model->find($id);

        $task->update($data);

        return $task->fresh();
    }

    public function getAll()
    {
        return $this->model->where('is_active', true)->orderBy('id', 'asc')->get();
    }

    public function getById($id)
    {
        return $this->model->where('id', $id)->where('is_active', true)->get();
    }

    public function getByEmployeeId($id)
    {
        return $this->model->where('employee_id', $id)->first();
    }

    public function getTasksBySprintIdListing($id)
    {
        return $this->model->where('sprint_id', $id)->get();
    }

    public function deactivateTask($id)
    {
        $task = $this->model->where('id', '=', $id)->first();

        $task->is_active = false;

        $task->save();

        return $task;
    }

    public function getByStatus($status)
    {
        return $this->model->where('status', '=', $status)->count();
    }

    public function count()
    {
        return $this->model->where('is_active', true)->count();
    }
}

?>
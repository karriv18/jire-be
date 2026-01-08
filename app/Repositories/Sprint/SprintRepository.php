<?php

namespace App\Repositories\Sprint;
use App\Models\Sprint;
use App\Repositories\BaseRepository;

class SprintRepository extends BaseRepository
{

    public function __construct(Sprint $sprint)
    {
        parent::__construct($sprint);
    }

    public function create($sprint)
    {
        return $this->model->create($sprint);
    }

    public function update($id, $sprint_data)
    {
        $sprint = $this->model->find($id);

        $sprint->update($sprint_data);

        return $sprint->fresh();
    }

    public function getAll()
    {
        return $this->model->where('is_active', true)->orderBy('id', 'asc')->get();
    }

    public function getById($id)
    {
        return $this->model->where('id', $id)->where('is_active', true)->get();
    }

    public function deactivateSprint($id)
    {
        $sprint = $this->model->where('id', '=', $id)->first();
        
        $sprint->is_active = false;

        $sprint->save();
        
        return $sprint;
    }

    public function count()
    {
        return $this->model->where('is_active', true)->count();
    }
}
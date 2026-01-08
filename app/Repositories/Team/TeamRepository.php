<?php

namespace App\Repositories\Team;
use App\Models\Teams;
use App\Repositories\BaseRepository;

class TeamRepository extends BaseRepository
{

    public function __construct(Teams $team)
    {
        parent::__construct($team);
    }

    public function create($team)
    {
        return $this->model->create($team);
    }

    public function update($id, $team_data)
    {
        $team = $this->model->find($id);

        $team->update($team_data);

        return $team->fresh();
    }

    public function getAll()
    {
        return $this->model::all();
    }

    public function getById($id)
    {
        return $this->model->where('id', $id)->get();
    }

    public function deactivateTeam($id)
    {
        $team = $this->model->where('id', '=', $id)->first(); 

        $team->is_active = false;

        $team->save();

        return $team;

    }

    public function count()
    {
        return $this->model::count();
    }
}

?>
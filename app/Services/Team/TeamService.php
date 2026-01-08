<?php

namespace App\Services\Team;
use App\Models\Teams;
use App\Repositories\Team\TeamRepository;

class TeamService
{

    public function __construct(
        private readonly TeamRepository $team_repository
    ) {
    }

    public function create($team_data): Teams
    {
        return $this->team_repository->create($team_data);
    }

    public function update($id, $team_data)
    {
        return $this->team_repository->update($id, $team_data);
    }

    public function getById($id)
    {
        return $this->team_repository->getById($id);
    }

    public function getAll()
    {
        return $this->team_repository->getAll();
    }

    public function deactivateTeam($id)
    {
        return $this->team_repository->deactivateTeam($id);
    }
}

?>
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class TeamController extends Controller
{
    use ApiResponse;
    public function TeamAll()
    {
        $teams = Team::where('status', 'active')->latest()->get();
        if ($teams->isEmpty()) {
            return $this->error([], 'Teams not found', 200);
        }

        return $this->success($teams, 'Teams fetch Successful!', 200);
    }

    public function single(int $id){
        $data = Team::query()
                ->where('id', $id)
                ->where('status', 'active')
                ->first();

        if ($data == null) {
            return $this->error([], 'Team not found', 200);
        }

        return $this->success($data, 'Team fetch Successful!', 200);
    }
}

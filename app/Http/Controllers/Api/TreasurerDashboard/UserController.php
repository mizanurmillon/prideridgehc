<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class UserController extends Controller
{
    use ApiResponse;
    public function allShareHolder() {
        $data = User::select(['id', 'name'])->where('role', 'share_holder')->get();

        if ($data->isEmpty()) {
            return $this->error([], 'ShareHolders not found', 200);
        }

        return $this->success($data, 'ShareHolders fetch Successful!', 200);
    }
}

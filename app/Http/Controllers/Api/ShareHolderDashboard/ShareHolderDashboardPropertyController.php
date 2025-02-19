<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Http\Controllers\Controller;
use App\Models\Properties;
use App\Models\UserProperties;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class ShareHolderDashboardPropertyController extends Controller
{
    use ApiResponse;
    public function current(Request $request) {

        $user = auth()->user();

        if(!$user) {
            return $this->error([], "User Not Found", 401);
        }

        $query = Properties::with(['images'])->where('status', 'active')->where('progress_status', 'In Progress');


        if ($request->has('year')) {
            $query = $query->whereYear('created_at', $request->year);
        }


        $data = $query->latest()->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Current Property not found', 200);
        }

        return $this->success($data, 'Current Property fetch Successful!', 200);
    }

    public function ongoing(Request $request) {

        $user = auth()->user();

        if(!$user) {
            return $this->error([], "User Not Found", 401);
        }

        $query = Properties::with(['images'])->where('status', 'active')->where('progress_status', 'Pending');


        if ($request->has('year')) {
            $query = $query->whereYear('created_at', $request->year);
        }


        $data = $query->latest()->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Ongoing Property not found', 200);
        }

        return $this->success($data, 'Ongoing Property fetch Successful!', 200);
    }
}

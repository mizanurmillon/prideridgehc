<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Http\Controllers\Controller;
use App\Models\Communication;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CommunicationController extends Controller
{
    use ApiResponse;
    public function communicationAll(){
        $data = Communication::where('status', 'active')->latest()->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Communication Event not found', 200);
        }

        return $this->success($data, 'Communication Event fetch Successful!', 200);
    }
     public function communicationSingle(string $slug){
        $data = Communication::query()
                ->where('slug', $slug)
                ->where('status', 'active')
                ->first();

        if ($data == null) {
            return $this->error([], 'Communication Event not found', 200);
        }
        return $this->success($data, 'Communication Event fetch Successful!', 200);
    }
}

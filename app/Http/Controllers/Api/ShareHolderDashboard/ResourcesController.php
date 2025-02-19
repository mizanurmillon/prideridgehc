<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourcesCategory;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ResourcesController extends Controller
{
    use ApiResponse;
    public function resourcesAll(){
       $resources = ResourcesCategory::with('resources')->where('status', 'active')->get();

       if ($resources->isEmpty()) {
        return $this->error([], 'Resources not found', 200);
    }

    return $this->success($resources, 'Resources fetch Successful!', 200);
    }

}

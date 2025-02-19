<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PropertyType;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PropertyStatusController extends Controller
{
    use ApiResponse;
    public function status()
    {
        $propertyTypes = PropertyType::with('sub_properties.properties')->withCount(['properties'])->where('status', 'active')->get();
        if ($propertyTypes->isEmpty()) {
            return $this->error([], 'Property Types not found', 200);
        }

        return $this->success($propertyTypes, 'Property Types fetch Successful!', 200);
    }
}

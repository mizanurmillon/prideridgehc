<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class PropertyTypeController extends Controller
{
    use ApiResponse;
    public function PropertyTypeAll()
    {
        // Fetch all property types
        $propertyTypes = PropertyType::withCount('properties')->where('status', 'active')->get();

        if ($propertyTypes->isEmpty()) {
            return $this->error([], 'Property Types not found', 200);
        }

        return $this->success($propertyTypes, 'Property Types fetch Successful!', 200);

    }
}

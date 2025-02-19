<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\Properties;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class PropertyController extends Controller
{
    use ApiResponse;
    public function allProperty() {
        $data = Properties::select(['id', 'title'])->where('status', 'active')->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Properties not found', 200);
        }

        return $this->success($data, 'Properties fetch Successful!', 200);
    }

    public function allPropertyList() {
        $data = Properties::with('property_type')
                            ->withSum('shareHolderProfits', 'profit')
                            ->where('status', 'active')
                            ->latest()->paginate(10);

        if ($data->isEmpty()) {
            return $this->error([], 'Properties not found', 200);
        }

        return $this->success($data, 'Properties fetch Successful!', 200);
    }

    public function propertyDetails($id) {

        $data = Properties::select(['id', 'title'])
                            ->with('users')
                            ->where('id', $id)->paginate(10);

        if (!$data) {
            return $this->error([], 'Property not found', 200);
        }

        return $this->success($data, 'Property fetch Successful!', 200);
    }
}

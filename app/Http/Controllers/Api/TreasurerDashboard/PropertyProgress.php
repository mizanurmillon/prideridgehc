<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\Properties;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Validator;

class PropertyProgress extends Controller
{
    use ApiResponse;
    public function editPropertyProgress($id) {
        $data = Properties::find($id);

        if ($data == null) {
            return $this->error([], 'Property not found', 200);
        }

        return $this->success($data, 'Property fetch Successful!', 200);
    }

    public function updatePropertyProgress(Request $request, $id) {
        
        $validator = Validator::make($request->all(), [
            'progress_status' => 'required',
            'progress' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {
            $data = Properties::find($id);
            $data->progress = $request->progress;
            $data->progress_status = $request->progress_status;
            $data->save();

            return $this->success($data, 'Property Progress Updated.', 200);

        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}

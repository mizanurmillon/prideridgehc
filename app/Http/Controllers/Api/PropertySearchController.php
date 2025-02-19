<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Properties;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Traits\ApiResponse;

class PropertySearchController extends Controller
{
    use ApiResponse;
    public function search(Request $request) {

        $validator = Validator::make($request->all(), [
            'location' => 'nullable|string|max:255',
            'property_type' => 'nullable|integer|exists:property_types,id',
            'price' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {

            $query = Properties::where('status', 'active');

            if ($request->has('location') && !empty($request->location)) {
                $query = $query->where('location', 'like', "%$request->location%");
            }

            if ($request->has('property_type')) {
                $query = $query->where('property_type_id', $request->property_type);
            }

            if ($request->has('price')) {
                $query = $query->where('price', '<=', $request->price);
            }


            $data = $query->latest()->paginate(12);

            if ($data->isEmpty()) {
                return $this->error([], 'Property not found', 200);
            }

            return $this->success($data, 'Property fetch Successful!', 200);

        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}

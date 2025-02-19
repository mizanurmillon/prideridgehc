<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PropertyMail;
use App\Models\Properties;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class PropertyController extends Controller
{
    use ApiResponse;
    public function allProperty(Request $request)
    {
        $query = Properties::where('status', 'active');


        if ($request->has('property_type')) {
            $query = $query->where('property_type_id', $request->property_type);
        }

        if ($request->has('property_sub_type')) {
            $query = $query->where('sub_property_id', $request->property_sub_type);
        }


        $data = $query->latest()->paginate(12);

        if ($data->isEmpty()) {
            return $this->error([], 'Property not found', 200);
        }

        return $this->success($data, 'Property fetch Successful!', 200);
    }

    public function latestProperty() {
        $data = Properties::where('status', 'active')->latest()->take(3)->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Property not found', 200);
        }

        return $this->success($data, 'Property fetch Successful!', 200);
    }

    public function single(string $slug) {

        $data = Properties::query()
                ->with(['images', 'property_type'])
                ->where('slug', $slug)
                ->where('status', 'active')
                ->first();

        if ($data == null) {
            return $this->error([], 'Property not found', 200);
        }

        return $this->success($data, 'Property fetch Successful!', 200);
    }

    public function related(int $id) {

        $data = Properties::query()
                ->where('property_type_id', $id)
                ->where('status', 'active')
                ->inRandomOrder()
                ->take(6)
                ->get();

        if ($data == null) {
            return $this->error([], 'Property not found', 200);
        }

        return $this->success($data, 'Property fetch Successful!', 200);
    }

    public function contact(Request $request) {

        $validator = Validator::make($request->all(), [
            'property_name' => 'required|string|max:255',
            'property_thumbnail' => 'required|string',
            'name' => 'required|string|max:255',
            'number' => 'required|numeric',
            'email' => 'required|email',
            'who_am_i' => 'required|string',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {

            $data = [
                'property_name' => $request->property_name,
                'property_thumbnail' => $request->property_thumbnail,
                'name' => $request->name,
                'number' => $request->number,
                'email' => $request->email,
                'who_am_i'=> $request->who_am_i,
                'message' => $request->message
            ];

            Mail::to(config('app.mail_goto'))->send(new PropertyMail($data));

            return $this->success($data, 'Message Send.', 200);

        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}

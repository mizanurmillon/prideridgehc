<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Officer;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ListOfficersController extends Controller
{
    use ApiResponse;
    public function ListOfficersAll()
    {
        $list_officers = Officer::where('status', 'active')->latest()->get();

        if ($list_officers->isEmpty()) {
            return $this->error([], 'Officer not found', 200);
        }

        return $this->success($list_officers, 'Officer fetch Successful!', 200);
    }
}

<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class UserListController extends Controller
{
    use ApiResponse;
    public function shareHolderUser(Request $request)
    {

        $query = User::where('role', 'share_holder');

        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('email') && !empty($request->email)) {
            $query->orWhere('email', 'like', '%' . $request->email . '%');
        }

        if ($request->has('number') && !empty($request->number)) {
            $query->orWhere('number', 'like', '%' . $request->number . '%');
        }

        if ($request->has('address') && !empty($request->address)) {
            $query->orWhere('address', 'like', '%' . $request->address . '%');
        }

        $data = $query->paginate(10);

        if ($data->isEmpty()) {
            return $this->error([], 'Share holder Account not found', 404);
        }

        return $this->success($data, 'Share holder Account found successfully', 200);
    }

    // public function shareHolderUserDetails(Request $request, $id)
    // {
    //     $query = User::select('users.id', 'users.name', 'users.role')
    //         ->where('id', $id);

    //     // Filter based on related properties
    //     if ($request->has('title') && !empty($request->title)) {
    //         $query->whereHas('properties', function ($propertyQuery) use ($request) {
    //             $propertyQuery->where('title', 'like', '%' . $request->title . '%');
    //         });
    //     }

    //     $data = $query->with(['properties' => function ($propertyQuery) use ($request) {
    //         $propertyQuery->with(['shareHolderProfits' => function ($profitQuery) {
    //             $profitQuery->selectRaw('properties_id, SUM(profit) as total_profit')
    //                 ->where('profit', '>', 0)
    //                 ->groupBy('properties_id');
    //         }]);
    //     }])->paginate(10);

    //     if ($data->isEmpty()) {
    //         return $this->error([], 'Share holder not found', 404);
    //     }

    //     return $this->success($data, 'Share holder found successfully', 200);
    // }





    public function shareHolderUserDelete($id)
    {
        $data = User::find($id);

        if (!$data) {

            return $this->error([], 'Share holder Account not found', 404);
        }

        if ($data->avatar) {
            $image_path = public_path($data->avatar);
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        $data->delete();

        return $this->success([], 'Share holder Account deleted successfully', 200);
    }
}

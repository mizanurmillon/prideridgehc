<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ShareHolderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::whereNot('role', 'admin')->where('role', 'share_holder')->latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('avatar', function ($data) {
                    $url = asset($data->avatar);
                    if (empty($data->avatar)) {
                        $url = asset('backend/images/profile.jpeg');
                    }
                    return '<img src="' . $url . '" alt="avatar" class="rounded" style="width: 50px; height: 50px;">';

                })
                ->addColumn('role', function ($data) {
                    if($data->role == 'share_holder') {
                        return '<span class="badge bg-success text-white">Share Holder</span>';
                    }
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.share_holders.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status', 'action', 'avatar','role'])
                ->make();
        }
        return view('backend.layouts.users.share_holder.index');
    }

    public function status($id)
    {
        $user = User::find($id);
        if ($user->status == 'active') {
            $user->status = 'inactive';
            $user->save();

            return response()->json([
                'success' => false,
                'message' => 'Unactivated Share Holder User.',
                'data'    => $user,
            ]);
        } else {
            $user->status = 'active';
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Activated Share Holder User.',
                'data'    => $user,
            ]);
        }
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if ($user->avatar) {
            $previousImagePath = public_path($user->avatar);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $user->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Share Holder Account deleted successfully.',
        ]);
    }

    public function edit($id)
    {
        $data = User::find($id);
        return view('backend.layouts.users.share_holder.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'primary_beneficiary' => 'nullable|string',
            'secondary_beneficiary' => 'nullable|string',
        ]);

        $user = User::find($id);
        $user->primary_beneficiary = $request->primary_beneficiary;
        $user->secondary_beneficiary = $request->secondary_beneficiary;
        $user->save();

        return redirect()->route('admin.shareholders.index')->with('t-success', 'Share Holder Beneficiary updated successfully.');


    }
}

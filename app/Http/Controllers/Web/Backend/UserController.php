<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Mail\UserMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::whereNot('role', 'admin')->whereNot('role', 'share_holder')->latest();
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
                    if($data->role == 'treasurer') {
                        return '<span class="badge bg-success text-white">Treasurer</span>';
                    }elseif($data->role == 'accountant') {
                        return '<span class="badge bg-info text-white">Accountant</span>';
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
                              <a href="' . route('admin.users.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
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
        return view('backend.layouts.users.index');
    }

    public function create()
    {
        return view('backend.layouts.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'phone' => 'required|numeric',
            'password' => 'required',
            'role' => 'required'
        ]);

        $password = $request->password;
        $password_hash = Hash::make($password);

        try {
            $user = User::create([
                'id_no' => generateCode('User', ''),
                'name' => $request->name,
                'number' => $request->phone,
                'email' => $request->email,
                'password' => $password_hash,
                'address' => $request->address,
                'role' => $request->role
            ]);

            $data = [
                'name' => $user->name,
                'number' => $user->number,
                'email' => $user->email,
                'password' => $password
            ];
            Mail::to($user->email)->send(new UserMail($data));

            return redirect()->route('admin.users.index')->with('t-success', 'User created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('backend.layouts.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users,email,'.$id,
            'phone' => 'required|numeric',
            'role' => 'required'
        ]);

        $user = User::find($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'number' => $request->phone,
            'address' => $request->address,
            'role' => $request->role
        ]);
        return redirect()->route('admin.users.index')->with('t-success', 'User updated successfully.');
    }

    public function status($id)
    {
        $user = User::find($id);
        if ($user->status == 'active') {
            $user->status = 'inactive';
            $user->save();

            return response()->json([
                'success' => false,
                'message' => 'Unactivated User.',
                'data'    => $user,
            ]);
        } else {
            $user->status = 'active';
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Activated User.',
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
            'message'   => 'Account deleted successfully.',
        ]);
    }
}

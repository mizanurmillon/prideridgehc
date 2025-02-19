<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Team::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('photo', function ($data) {
                    $url = asset($data->photo);

                    return '<img src="' . $url . '" alt="photo" width="50px" height="50px">';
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
                              <a href="' . route('admin.teams.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status', 'action', 'photo'])
                ->make();
        }
        return view('backend.layouts.teams.index');
    }

    public function create()
    {
        return view('backend.layouts.teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:teams,email',
            'phone' => 'required|numeric',
            'designation' =>'required',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'image' => 'required|image|mimes:png,jpg,jpeg|max:4048',
            'description' => 'nullable|max:5000',
        ]);

        if ($request->hasFile('image')) {
            $image        = $request->file('image');
            $imageName    = uploadImage($image, 'Team');
        }
        try {
            Team::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'designation' => $request->designation,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'instagram' => $request->instagram,
                'photo' => $imageName,
                'description' => $request->description,
            ]);
            return redirect()->route('admin.teams.index')->with('t-success', 'Team created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $team = Team::find($id);
        return view('backend.layouts.teams.edit', compact('team'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'designation' =>'required',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'image' => 'image|mimes:png,jpg,jpeg|max:4048',
            'description' => 'nullable|max:5000',
        ]);

        $team = Team::find($id);
        if ($request->hasFile('image')) {

            if ($team->photo) {
                
                $previousImagePath = public_path($team->photo);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $image        = $request->file('image');
            $imageName    = uploadImage($image, 'Team');
        }else {
            $imageName = $team->photo;
        }
        try{
            $team->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'designation' => $request->designation,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'instagram' => $request->instagram,
                'photo' => $imageName,
                'description' => $request->description,
            ]);
            return redirect()->route('admin.teams.index')->with('t-success', 'Team updated successfully');
        }catch (\Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $team = Team::find($id);
        if ($team->photo) {
            $previousImagePath = public_path($team->photo);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $team->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $team = Team::find($id);
        if ($team->status == 'active') {
            $team->status = 'inactive';
            $team->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $team,
            ]);
        } else {
            $team->status = 'active';
            $team->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $team,
            ]);
        }
    }
}

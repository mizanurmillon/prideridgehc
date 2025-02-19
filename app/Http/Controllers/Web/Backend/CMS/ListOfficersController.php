<?php

namespace App\Http\Controllers\Web\Backend\CMS;


use App\Http\Controllers\Controller;
use App\Models\Officer;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ListOfficersController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Officer::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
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
                              <a href="' . route('admin.list.of.officer.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status', 'action', 'image'])
                ->make();
        }
        return view('backend.layouts.list_officers.index');
    }

    public function create()
    {
        return view('backend.layouts.list_officers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'image' => 'required|image|mimes:png,jpg,jpeg|max:4048',
        ]);

        if ($request->hasFile('image')) {
            $image        = $request->file('image');
            $imageName    = uploadImage($image, 'Officer');
        }
        try {
            Officer::create([
                'name' => $request->name,
                'designation' => $request->designation,
                'photo' => $imageName,
            ]);
            return redirect()->route('admin.list.of.officer.index')->with('t-success', 'Officer created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit(int $id)
    {
        $officer = Officer::findOrFail($id);
        return view('backend.layouts.list_officers.edit', compact('officer'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name' => 'required',
            'designation' => 'nullable',
            'image' => 'image|mimes:png,jpg,jpeg|max:4048',
        ]);
        $officer = Officer::findOrFail($id);
        if ($request->hasFile('image')) {
            if ($officer->photo) {
                $previousImagePath = public_path($officer->photo);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $image        = $request->file('image');
            $imageName    = uploadImage($image, 'Officer');
        }else {
            $imageName = $officer->photo;
        }
        try {
            $officer->update([
                'name' => $request->name,
                'designation' => $request->designation,
                'photo' => $imageName,
            ]);
            return redirect()->route('admin.list.of.officer.index')->with('t-success', 'Officer updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        $officer = Officer::findOrFail($id);
        if ($officer->photo) {
            $previousImagePath = public_path($officer->photo);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $officer->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function status(Request $request)
    {
        $officer = Officer::findOrFail($request->id);
        if ($officer->status == 'active') {
            $officer->status = 'inactive';
            $officer->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $officer,
            ]);
        } else {
            $officer->status = 'active';
            $officer->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $officer,
            ]);
        }
    }
}

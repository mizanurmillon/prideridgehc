<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Http\JsonResponse;

class PropertyTypeController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {

            $data = PropertyType::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon', function ($data) {
                    $url = asset($data->icon);
                    $image       = "<img src='$url' width='50px' height='50px'>";
                    return $image;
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
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.property_types.edit', ['id' => $data->id]) . '" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['icon', 'status', 'action'])
                ->make(true);
        }
        return view('backend.layouts.propertyType.index');
    }

    public function create() {
        return view('backend.layouts.propertyType.create');
    }

    public function store(Request $request) {

        $request->validate([
            'name' => 'required|string',
            'icon' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        try {

            if ($request->hasFile('icon')) {
                $image                        = $request->file('icon');
                $imageName                    = uploadImage($image, 'PropertyType');
            }

            PropertyType::create([
                'name'=> $request->input('name'),
                'icon'=> $imageName
            ]);

            return to_route('admin.property_types.index')->with('t-success', 'Property Type Created');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id) {
        $data = PropertyType::findOrFail($id);
        return view('backend.layouts.propertyType.edit', compact('data'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|string',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $data = PropertyType::findOrFail($id);
        if ($request->hasFile('icon')) {

            if ($data->icon) {
                $previousImagePath = public_path($data->icon);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }


            $image                        = $request->file('icon');
            $imageName                    = uploadImage($image, 'PropertyType');
        }else {
            $imageName = $data->icon;
        }

        try {

            PropertyType::where('id', $id)->update([
                'name'=> $request->input('name'),
                'icon'=> $imageName,
            ]);

            return to_route('admin.property_types.index')->with('t-success', 'Blog Category Updated');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function status(int $id): JsonResponse {
        $data = PropertyType::findOrFail($id);
        if ($data->status == 'inactive') {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        }
    }

    public function destroy(int $id): JsonResponse {
        $data = PropertyType::findOrFail($id);

        if ($data->icon) {
            $previousImagePath = public_path($data->icon);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}

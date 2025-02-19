<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\ResourcesCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ResourcesCategoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ResourcesCategory::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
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
                              <a href="' . route('admin.resources_categories.edit', ['id' => $data->id]) . '" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('backend.layouts.resources-categories.index');
    }

    public function create()
    {
        return view('backend.layouts.resources-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        try {
            ResourcesCategory::create([
                'name' => $request->name,
            ]);
            return redirect()->route('admin.resources_categories.index')->with('t-success', 'Resources Category created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $category = ResourcesCategory::find($id);
        return view('backend.layouts.resources-categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);

        try {
            $category = ResourcesCategory::find($id);
            $category->name = $request->name;
            $category->save();
            return redirect()->route('admin.resources_categories.index')->with('t-success', 'Resources Category updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $category = ResourcesCategory::find($id);
            $category->delete();
            return response()->json(['success' => true, 'message' => 'Resources Category deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    public function status($id)
    {
        $category = ResourcesCategory::find($id);
        if ($category->status == 'active') {
            $category->status = 'inactive';
            $category->save();
            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $category,
            ]);
        } else {
            $category->status = 'active';
            $category->save();
            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $category,
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourcesCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ResourcesController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Resource::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('category', function ($data) {
                    return $data->category->name;
                })
                ->addColumn('description', function ($data) {
                    $description       = $data->description;
                    $description = strlen($description) > 40 ? substr($description, 0, 40) . '...' : $description;
                    return '<p>' . $description . '</p>';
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
                              <a href="' . route('admin.resources.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status','action','category','description'])
                ->make();
        }
        return view('backend.layouts.resources.index');
    }

    public function create()
    {
        $resources_categories = ResourcesCategory::all();
        return view('backend.layouts.resources.create',compact('resources_categories'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'resources_categories_id' => 'required',
            'url' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,txt',
        ]);
        if($request->hasFile('url')) {
            $url        = $request->file('url');
            $urlName    = uploadImage($url, 'resources');
        }
        try {
            $resource = Resource::create([
                'title' => $request->title,
                'description' => $request->description,
                'resources_categories_id' => $request->resources_categories_id,
                'url' => $urlName,
            ]);
            return redirect()->route('admin.resources.index')->with('t-success', 'Resource created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $resource = Resource::findOrFail($id);
        $resources_categories = ResourcesCategory::all();
        return view('backend.layouts.resources.edit', compact('resource','resources_categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'resources_categories_id' => 'required',
            'url' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,txt',
        ]);

        $data = Resource::findOrFail($id);
        if ($request->hasFile('url')) {
            if ($data->url) {
                $previousImagePath = public_path($data->url);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            $url                        = $request->file('url');
            $urlName                    = uploadImage($url, 'resources');
        }else {
            $urlName = $data->url;
        }
        try {
            $data->update([
                'title' => $request->title,
                'description' => $request->description,
                'resources_categories_id' => $request->resources_categories_id,
                'url' => $urlName,
            ]);
            return redirect()->route('admin.resources.index')->with('t-success', 'Resource updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }

    }

    public function destroy($id)
    {
        $data = Resource::findOrFail($id);
        if ($data->url) {
            $previousImagePath = public_path($data->url);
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

    public function status($id)
    {
        $data = Resource::findOrFail($id);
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
}

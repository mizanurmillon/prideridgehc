<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceImage;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Service::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    $url = asset($data->image);

                    return '<img src="' . $url . '" alt="image" width="50px" height="40">';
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
                              <a href="' . route('admin.services.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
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
        return view('backend.layouts.service.index');
    }

    public function create()
    {
        return view('backend.layouts.service.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'short_description' => 'required|max:1000',
            'description' => 'required',
            'image' => 'required|image|mimes:png,jpg,jpeg|max:4048',
            'gallery_images.*' => 'nullable|image|mimes:png,jpg,jpeg|max:4048',
        ]);

        if ($request->hasFile('image')) {
            $image        = $request->file('image');
            $imageName    = uploadImage($image, 'Service');
        }

        try {
           $service = Service::create([
                'title' => $request->title,
                'slug' => generateUniqueSlug($request->title, 'services'),
                'short_description' => $request->short_description,
                'description' => $request->description,
                'image' => $imageName,
                'status' => 'active',
            ]);

            // gallery images
            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $imageName    = uploadImage($image, 'Service/gallery_images');
                    ServiceImage::create([
                        'service_id' => $service->id,
                        'image_url' => $imageName,
                    ]);
                }
            }
            return redirect()->route('admin.services.index')->with('t-success', 'Service created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    //edit
    public function edit($id)
    {
        $service = Service::with('service_images')->find($id);
        return view('backend.layouts.service.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'short_description' => 'required|max:1000',
            'description' => 'required',
            'image' => 'image|mimes:png,jpg,jpeg|max:4048',
            'gallery_images.*' => 'nullable|image|mimes:png,jpg,jpeg|max:4048',
        ]);
        $service = Service::find($id);
        if ($request->hasFile('image')) {

            if ($service->image) {
                $previousImagePath = public_path($service->image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $image        = $request->file('image');
            $imageName    = uploadImage($image, 'Service');
        }else {
            $imageName = $service->image;
        }
        try {
            $service->update([
                'title' => $request->title,
                'slug' => generateUniqueSlug($request->title, 'services'),
                'short_description' => $request->short_description,
                'description' => $request->description,
                'image' => $imageName,
            ]);

            // gallery images
            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $imageName    = uploadImage($image, 'Service/gallery_images');
                    ServiceImage::create([
                        'service_id' => $service->id,
                        'image_url' => $imageName,
                    ]);
                }
            }
            return redirect()->route('admin.services.index')->with('t-success', 'Service updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $service = Service::find($id);
        if ($service->image) {
            $previousImagePath = public_path($service->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $service->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $service = Service::find($id);
        if ($service->status == 'active') {
            $service->status = 'inactive';
            $service->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $service,
            ]);
        } else {
            $service->status = 'active';
            $service->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $service,
            ]);
        }
    }

    public function imageDelete(Request $request, $id)
    {
        $data = ServiceImage::find($id);

        if (empty($data)) {
            return response()->json([
                'success' => false,
                "t-success" => false,
                "message" => "Item not found."
            ], 404);
        }

        // Delete the image file from storage
        if (file_exists(public_path($data->image_url))) {
            unlink(public_path($data->image_url));
        }

        // Delete the record from the database
        $data->delete();

        return response()->json([
            'success' => true,
            "t-success" => true,
            "message" => "Image deleted successfully."
        ], 200);
    }
}

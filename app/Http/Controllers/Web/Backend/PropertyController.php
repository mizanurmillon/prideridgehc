<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Properties;
use App\Models\PropertyImage;
use App\Models\PropertyType;
use App\Models\SubProperty;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use Illuminate\Http\JsonResponse;

class PropertyController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {

            $data = Properties::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function ($data) {
                    $page_content       = $data->title;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60) . '...' : $page_content;
                    return '<p>' . $short_page_content . ' </p>';
                })
                ->addColumn('thumbnail', function ($data) {
                    $url = asset($data->thumbnail);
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
                    return '<div class="text-center">
                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">

                                    <a href="' . route('admin.property.single', ['id' => $data->id]) . '" class="btn btn-info text-white" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="' . route('admin.property.edit', ['id' => $data->id]) . '" class="btn btn-primary text-white" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </a>

                                </div>
                            </div>';
                })
                ->rawColumns(['title', 'thumbnail', 'status', 'action'])
                ->make(true);
        }
        return view('backend.layouts.property.index');
    }

    public function create() {
        $propertyTypes = PropertyType::where('status', 'active')->get();
        $subProperties = SubProperty::where('status', 'active')->get();
        return view('backend.layouts.property.create', compact('propertyTypes', 'subProperties'));
    }

    public function store(Request $request) {

        $request->validate([
            'title'                    => 'required|string',
            'price'                    => 'required|string|numeric', // Assuming price is a string (can be adjusted to numeric if needed)
            'description'              => 'required|string',
            'image'                    => 'required|image|mimes:png,jpg,jpeg|max:4048',
            'bedroom'                  => 'required|integer',
            'bathroom'                 => 'required|integer',
            'area'                     => 'required|string', // Assuming area can be text
            'building_year'            => 'required|string', // Nullable for when no building year is provided
            'acres'                    => 'required|string',
            'location'                 => 'required|string',
            'cumulative_days'          => 'required|string',
            'progress'                 => 'nullable|string',
            'property_type_id'         => 'required|integer|exists:property_types,id',
            'sub_property_id'          => 'required|integer|exists:sub_properties,id',
            'progress_status'          => 'required|string|in:In Progress,Pending,Complete,Cancel',
            'type'                     => 'required|string|in:buy,rent',
            'estimated_complete_date'  => 'required|date',
            'planing_date'             => 'required|date',
            'construction_start_date'  => 'required|date',
            'total_investment'         => 'required|string',
            'target_returris'          => 'required|string',
            'current_performance'      => 'required|string',
            'job_creation'             => 'nullable|string',
            'partnerships'             => 'required|string',
            'affordable_housing_units' => 'required|string',
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
            'gallery_images.*' => 'nullable|image|mimes:png,jpg,jpeg|max:4048',
        ]);

        try {

            // Handle the image upload (if it exists)
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = uploadImage($image, 'Properties'); // Adjust the upload path if necessary
            } else {
                $imageName = null; // If no image is uploaded, set the image name to null
            }

            // Create a new property in the database
            $property = Properties::create([
                'title'                    => $request->input('title'),
                'slug'                    => generateUniqueSlug($request->input('title'), 'properties'),
                'price'                    => $request->input('price'),
                'description'              => $request->input('description'),
                'thumbnail'                    => $imageName,
                'bedroom'                  => $request->input('bedroom'),
                'bathroom'                 => $request->input('bathroom'),
                'area'                     => $request->input('area'),
                'building_year'            => $request->input('building_year'),
                'acres'                    => $request->input('acres'),
                'location'                 => $request->input('location'),
                'cumulative_days'          => $request->input('cumulative_days'),
                'progress'                 => $request->input('progress') ?? 0,
                'property_type_id'         => $request->input('property_type_id'),
                'sub_property_id'          => $request->input('sub_property_id'),
                'progress_status'          => $request->input('progress_status'),
                'type'                     => $request->input('type'),
                'estimated_complete_date'  => $request->input('estimated_complete_date'),
                'planing_date'             => $request->input('planing_date'),
                'construction_start_date'  => $request->input('construction_start_date'),
                'total_investment'         => $request->input('total_investment'),
                'target_returris'          => $request->input('target_returris'),
                'current_performance'      => $request->input('current_performance'),
                'job_creation'             => $request->input('job_creation'),
                'partnerships'             => $request->input('partnerships'),
                'affordable_housing_units' => $request->input('affordable_housing_units'),
                'latitude' => $request->input('lat'),
                'longitude' => $request->input('long'),
            ]);

            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $imageName    = uploadImage($image, 'Property/gallery_images');
                    PropertyImage::create([
                        'properties_id' => $property->id,
                        'image_url' => $imageName,
                    ]);
                }
            }

            return to_route('admin.property.index')->with('t-success', 'Property Created Successfully');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id) {
        $property = Properties::with('images')->findOrFail($id);
        $propertyTypes = PropertyType::where('status', 'active')->get();
        $subProperties = SubProperty::where('status', 'active')->get();
        return view('backend.layouts.property.edit', compact('property', 'propertyTypes', 'subProperties'));
    }

    public function update(Request $request, $id) {
        // Validate the incoming request
        $request->validate([
            'title' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'bedroom' => 'required|integer',
            'bathroom' => 'required|integer',
            'area' => 'required|string',
            'building_year' => 'required|string',
            'acres' => 'required|string',
            'location' => 'required|string',
            'progress' => 'nullable|string',
            'cumulative_days' => 'required|integer',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:4048', // Image validation
            'property_type_id' => 'required|integer|exists:property_types,id',
            'sub_property_id' => 'required|integer|exists:sub_properties,id',
            'progress_status' => 'required|string',
            'type' => 'required|in:buy,rent',
            'estimated_complete_date' => 'required|date',
            'planing_date' => 'required|date',
            'construction_start_date' => 'required|date',
            'total_investment' => 'required|string',
            'target_returris' => 'required|string',
            'current_performance' => 'required|string',
            'job_creation' => 'nullable|string',
            'partnerships' => 'required|string',
            'affordable_housing' => 'required|string',
            'gallery_images.*' => 'nullable|image|mimes:png,jpg,jpeg|max:4048',
        ]);

        // Retrieve the property using the provided ID
        $property = Properties::findOrFail($id);

        // Handle image upload if a new image is provided
        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($property->thumbnail) {
                $previousImagePath = public_path($property->thumbnail);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            // Handle the new image upload
            $image = $request->file('image');
            $imageName = uploadImage($image, 'Properties'); // Make sure the `uploadImage` function is adapted for properties
        } else {
            // If no new image, retain the existing image
            $imageName = $property->thumbnail;
        }

        try {
            // Update the property data
            $property->update([
                'title' => $request->input('title'),
                'slug' => generateUniqueSlug($request->input('title'), 'properties'), // Assuming you have a slug generator for properties
                'price' => $request->input('price'),
                'description' => $request->input('description'),
                'bedroom' => $request->input('bedroom'),
                'bathroom' => $request->input('bathroom'),
                'area' => $request->input('area'),
                'building_year' => $request->input('building_year'),
                'acres' => $request->input('acres'),
                'location' => $request->input('location'),
                'progress' => $request->input('progress'),
                'cumulative_days' => $request->input('cumulative_days'),
                'thumbnail' => $imageName,
                'property_type_id' => $request->input('property_type_id'),
                'sub_property_id' => $request->input('sub_property_id'),
                'progress_status' => $request->input('progress_status'),
                'type' => $request->input('type'),
                'estimated_complete_date' => $request->input('estimated_complete_date'),
                'planing_date' => $request->input('planing_date'),
                'construction_start_date' => $request->input('construction_start_date'),
                'total_investment' => $request->input('total_investment'),
                'target_returris' => $request->input('target_returris'),
                'current_performance' => $request->input('current_performance'),
                'job_creation' => $request->input('job_creation'),
                'partnerships' => $request->input('partnerships'),
                'affordable_housing_units' => $request->input('affordable_housing'),
            ]);

            // gallery images
            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $imageName    = uploadImage($image, 'Property/gallery_images');
                    PropertyImage::create([
                        'properties_id' => $property->id,
                        'image_url' => $imageName,
                    ]);
                }
            }

            // Redirect back with a success message
            return to_route('admin.property.index')->with('t-success', 'Property Updated');

        } catch (\Exception $e) {
            // Handle any errors that occur during the update
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function status(int $id): JsonResponse {
        $data = Properties::findOrFail($id);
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
        $data = Properties::findOrFail($id);
        if ($data->image) {
            $previousImagePath = public_path($data->image);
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

    public function single(int $id): View {
        $property = Properties::with('images')->findOrFail($id);

        return view('backend.layouts.property.single', compact('property'));
    }

    public function imageDelete(Request $request, $id)
    {
        $data = PropertyImage::find($id);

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

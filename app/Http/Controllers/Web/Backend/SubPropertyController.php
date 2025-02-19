<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\PropertyType;
use App\Models\SubProperty;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SubPropertyController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = SubProperty::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('property_type', function ($data) {
                    return $data->propertyType->name;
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
                              <a href="' . route('admin.sub_properties.edit', ['id' => $data->id]) . '" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['status', 'action','property_type'])
                ->make(true);
        }
        return view('backend.layouts.sub_property.index');
    }

    public function create()
    {
        $property_types = PropertyType::all();
        return view('backend.layouts.sub_property.create', compact('property_types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'property_type_id' => 'required',
        ]);
        $data = new SubProperty();
        $data->name = $request->name;
        $data->property_type_id = $request->property_type_id;
        $data->save();
        return redirect()->route('admin.sub_properties.index')->with('t-success', 'Sub Property Added Successfully');
    }

    public function edit($id)
    {
        $property_types = PropertyType::all();
        $data = SubProperty::findOrFail($id);
        return view('backend.layouts.sub_property.edit', compact('data', 'property_types'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'property_type_id' => 'required',
        ]);
        $data = SubProperty::findOrFail($id);
        $data->name = $request->name;
        $data->property_type_id = $request->property_type_id;
        $data->save();
        return redirect()->route('admin.sub_properties.index')->with('t-success', 'Sub Property Updated Successfully');
    }

    public function destroy($id)
    {
        $data = SubProperty::findOrFail($id);
        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $data = SubProperty::findOrFail($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }

}

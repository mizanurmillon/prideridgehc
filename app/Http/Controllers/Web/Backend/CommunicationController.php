<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Communication;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CommunicationController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Communication::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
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
                              <a href="' . route('admin.communications.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status','action','description'])
                ->make();
        }
        return view('backend.layouts.communication.index');
    }

    public function create()
    {
        return view('backend.layouts.communication.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'description' => 'required',
        ]);
        $communication = new Communication();
        $communication->title = $request->title;
        $communication->slug = generateUniqueSlug($request->input('title'), 'communications');
        $communication->date = $request->date;
        $communication->start_time = $request->start_time;
        $communication->end_time = $request->end_time;
        $communication->location = $request->location;
        $communication->description = $request->description;
        $communication->save();
        return redirect()->route('admin.communications.index')->with('t-success', 'Communication added successfully');
    }

    public function edit($id)
    {
        $communication = Communication::find($id);
        return view('backend.layouts.communication.edit', compact('communication'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'description' => 'required',
        ]);
        $communication = Communication::find($id);
        $communication->title = $request->title;
        $communication->slug = generateUniqueSlug($request->input('title'), 'communications');
        $communication->date = $request->date;
        $communication->start_time = $request->start_time;
        $communication->end_time = $request->end_time;
        $communication->location = $request->location;
        $communication->description = $request->description;
        $communication->save();
        return redirect()->route('admin.communications.index')->with('t-success', 'Communication updated successfully');
    }

    public function status($id)
    {
        $data = Communication::find($id);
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
    public function destroy($id)
    {
        $communication = Communication::find($id);
        $communication->delete();
        return response()->json([
            't-success' => true,
            'message' => 'Communication deleted successfully',
        ]);
    }
}

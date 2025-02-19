<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\OpenJobs;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class JobController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = OpenJobs::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('job_name', 'LIKE', "%$searchTerm%");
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
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.jobs.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status','action'])
                ->make();
        }
        return view('backend.layouts.job.index');
    }

    public function create()
    {
        return view('backend.layouts.job.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'job_name' => 'required',
            'work_hour' => 'required',
            'description' => 'required',
            'job_type' => 'required',
            'location' => 'required',
        ]);

        try {
            OpenJobs::create([
                'job_name' => $request->job_name,
                'slug' => generateUniqueSlug($request->job_name, 'open_jobs'),
                'work_hour' => $request->work_hour,
                'description' => $request->description,
                'work_type' => $request->job_type,
                'location' => $request->location,
            ]);
            return redirect()->route('admin.jobs.index')->with('t-success', 'Job created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function edit($id)
    {
        $data = OpenJobs::findOrFail($id);
        return view('backend.layouts.job.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'job_name' => 'required',
            'work_hour' => 'required',
            'description' => 'required',
            'job_type' => 'required',
            'location' => 'required',
        ]);
        try {
            OpenJobs::where('id', $id)->update([
                'job_name' => $request->job_name,
                'slug' => generateUniqueSlug($request->job_name, 'open_jobs'),
                'work_hour' => $request->work_hour,
                'description' => $request->description,
                'work_type' => $request->job_type,
                'location' => $request->location,
            ]);
            return redirect()->route('admin.jobs.index')->with('t-success', 'Job updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $data = OpenJobs::find($id);
        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function status($id)
    {
        $data = OpenJobs::find($id);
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

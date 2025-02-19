<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\JobApply;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ApplyJobController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = JobApply::latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('job_name', function ($data) {
                    return $data->job->job_name;
                })
                ->addColumn('cover_letter', function ($data) {
                    $cover_letter       = $data->cover_letter;
                    $cover_letter = strlen($cover_letter) > 120 ? substr($cover_letter, 0, 120) . '...' : $cover_letter;
                    return '<p>' . $cover_letter . '</p>';
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "accepted") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                            <a href="' . route('admin.job.applied_jobs.show', $data->id) . '" type="button" class="btn btn-info text-white" title="View">
                            <i class="bi bi-eye"></i>
                            </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['status', 'action','job_name','cover_letter'])
                ->make(true);
        }
        return view('backend.layouts.apply_job.index');
    }

    public function show($id)
    {
        $job_apply = JobApply::with('job')->find($id);
        return view('backend.layouts.apply_job.show', compact('job_apply'));
    }

    public function destroy($id)
    {
        $job_apply = JobApply::find($id);
        if ($job_apply->resume) {
            $previousImagePath = public_path($job_apply->resume);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $job_apply->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
    public function status($id)
    {
        $job_apply = JobApply::find($id);
        if ($job_apply->status == 'pending') {
            $job_apply->status = 'accepted';
            $job_apply->save();
            return response()->json([
                'success' => true,
                'message' => 'Accepted Successfully.',
                'data'    => $job_apply,
            ]);

        } else {
            $job_apply->status = 'pending';
            $job_apply->save();
            return response()->json([
                'success' => false,
                'message' => 'Rejected Successfully.',
                'data'    => $job_apply,
            ]);
        }
    }
}

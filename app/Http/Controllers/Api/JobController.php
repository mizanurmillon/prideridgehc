<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobApply;
use App\Models\OpenJobs;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    use ApiResponse;
    public function JobAll(){
        $job = OpenJobs::where('status', 'active')->latest()->get();
        if ($job->isEmpty()) {
            return $this->error([], 'Job Post not found', 200);
        }
        return $this->success($job, 'Job Post fetch Successful!', 200);
    }

    public function single(string $slug){
        $data = OpenJobs::query()
                ->where('slug', $slug)
                ->where('status', 'active')
                ->first();

        if ($data == null) {
            return $this->error([], 'Job not found', 200);
        }

        return $this->success($data, 'Job fetch Successful!', 200);
    }


    //jobs apply
    public function jobApply(Request $request){
        $validator = Validator::make($request->all(), [
            'cover_letter' => 'required|string|max:2000',
            'resume' => 'required|mimes:pdf|max:4048',

        ]);
        $job_id = $request->job_id;
        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $data = OpenJobs::find($job_id);

        if (!$data) {
            return $this->error([], 'Job not found', 200);
        }
        if($request->hasFile('resume')) {
            $image                        = $request->file('resume');
            $imageName                    = uploadImage($image, 'job/resume');
        }else {
            return $this->error([], 'Resume upload failed', 500);
        }
        try {
            JobApply::create([
                'job_id'=> $data->id,
                'cover_letter'=> $request->cover_letter,
                'resume'=> $imageName,
            ]);
            return $this->success([], 'Job Apply Successful!', 200);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}

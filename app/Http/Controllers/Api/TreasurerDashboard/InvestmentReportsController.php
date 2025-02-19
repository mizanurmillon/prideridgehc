<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\InvestmentReports;
use App\Models\User;
use App\Models\UserInvestmentReport;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InvestmentReportsController extends Controller
{
    use ApiResponse;
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'users' => 'required|string',
            'title' => 'required|string|max:255',
            'report_file' => 'required|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        if ($request->hasFile('report_file')) {
            $reportFile                        = $request->file('report_file');
            $reportFileName                    = uploadImage($reportFile, 'investment/report');
        }

        // $users = json_decode($request->users, true);

        try{
            DB::beginTransaction();

            $report = InvestmentReports::create([
                'title' => $request->title,
                'report_file' => $reportFileName,
            ]);

            // $data = [];
            // foreach ($users as $singleUser) {
            //     $user = User::find($singleUser['user_id']);

            //     if ($user) {
            //         $userReport = UserInvestmentReport::create([
            //             'investment_report_id'=> $report->id,
            //             'user_id'=> $user->id,
            //         ]);
            //         $data[] = $userReport;
            //     }
            // }

            // $response = [
            //     'report' => $report,
            //     'user_report' => $data
            // ];

            DB::commit();
            return $this->success($report, 'Report created successfully', '200');
        }catch (\Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function all()
    {
        $reports = InvestmentReports::latest()->get();

        if ($reports->isEmpty()) {
            return $this->error([], 'Report not found', 200);
        }

        return $this->success($reports, 'Report fetch Successful!', 200);
    }

    public function userAll() {
        // $user = auth()->user();

        // if(!$user) {
        //     return $this->error([], "User Not Found", 401);
        // }

        // $reports = $user->investmentReports;

        // if ($reports->isEmpty()) {
        //     return $this->error([], 'Report not found', 200);
        // }

        $reports = InvestmentReports::latest()->get();

        if ($reports->isEmpty()) {
            return $this->error([], 'Report not found', 200);
        }

        return $this->success($reports, 'Report fetch Successful!', 200);
    }

    public function single($id)
    {
        $report = InvestmentReports::find($id);

        if ($report == null) {
            return $this->error([], 'Report not found', 200);
        }

        return $this->success($report, 'Report fetch Successful!', 200);
    }

    public function update(int $id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'users' => 'required|string',
            'title' => 'required|string|max:255',
            'report_file' => 'nullable|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $report = InvestmentReports::find($id);

        if (!$report) {
            return $this->error([], 'Report not found', 200);
        }

        if ($request->hasFile('report_file')) {

            if ($report->report_file) {

                $previousImagePath = public_path($report->report_file);

                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $reportFile                        = $request->file('report_file');
            $imagereportFileNameName                    = uploadImage($reportFile, 'investment/report');
        }else {
            $imagereportFileNameName = $report->report_file;
        }

        // $users = json_decode($request->users, true);

        try {

            $report->update([
                'title' => $request->title,
                'report_file' => $imagereportFileNameName,
            ]);

            // $report->users()->detach();

            // $data = [];
            // foreach ($users as $singleUser) {
            //     $user = User::find($singleUser['user_id']);

            //     if ($user) {
            //         $userReport = UserInvestmentReport::create([
            //             'investment_report_id'=> $report->id,
            //             'user_id'=> $user->id,
            //         ]);
            //         $data[] = $userReport;
            //     }
            // }

            // $response = [
            //     'report' => $report,
            //     'user_report' => $data
            // ];

            return $this->success($report, 'Report updated successfully', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        $report = InvestmentReports::find($id);

        if ($report === null) {
            return $this->error([], 'Report not found', 404);
        }

        // $report->users()->detach();

        // if ($report->report_file) {
        //     $previousImagePath = public_path($report->report_file);
        //     if (file_exists($previousImagePath)) {
        //         unlink($previousImagePath);
        //     }
        // }

        // Soft delete the report
        $report->delete();

        // Return a success response
        return $this->success([], 'Report deleted successfully', 200);
    }
}

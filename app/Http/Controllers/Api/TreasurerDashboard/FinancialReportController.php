<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\FinancialReport;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FinancialReportController extends Controller
{
    use ApiResponse;

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'total_revenue' => 'required',
            'net_income' => 'required',
            'expanded_portfolio' => 'required',
            'report_url' => 'required|required|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        if ($request->hasFile('report_url')) {
            $reportFile                        = $request->file('report_url');
            $reportFileName                    = uploadImage($reportFile, 'financial/report');
        }

        try{
            $data = FinancialReport::create([
                'title' => $request->title,
                'total_revenue' => $request->total_revenue,
                'net_income' => $request->net_income,
                'expanded_portfolio' => $request->expanded_portfolio,
                'report_url' => $reportFileName,
            ]);
            return $this->success($data, 'Financial Report created successfully', 200);
        }catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function all()
    {
        $data = FinancialReport::all();

        if($data->isEmpty()) {

            return $this->error([], 'No Financial Report found', 200);

        }

        return $this->success($data, 'Financial Report found successfully', 200);
    }

    public function single($id)
    {
        $data = FinancialReport::find($id);
        if(!$data) {
            return $this->error([], 'No Financial Report found', 200);
        }
        return $this->success($data, 'Financial Report found successfully', 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'total_revenue' => 'required',
            'net_income' => 'required',
            'expanded_portfolio' => 'required',
            'report_url' => 'nullable|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $data = FinancialReport::find($id);

        if (!$data) {
            return $this->error([], 'No Financial Report found', 200);
        }

        if ($request->hasFile('report_url')) {
            if ($data->report_url) {
                $previousImagePath = public_path($data->report_url);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $reportFile                        = $request->file('report_url');
            $reportFileName                    = uploadImage($reportFile, 'financial/report');
        }else {
            $reportFileName = $data->report_url;
        }

        try{
            $data->update([
                'title' => $request->title,
                'total_revenue' => $request->total_revenue,
                'net_income' => $request->net_income,
                'expanded_portfolio' => $request->expanded_portfolio,
                'report_url' => $reportFileName,
            ]);
            return $this->success($data, 'Financial Report updated successfully', 200);
        }catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        $data = FinancialReport::find($id);
        if(!$data) {
            return $this->error([], 'No Financial Report found', 200);
        }
        if ($data->report_url) {
            $previousImagePath = public_path($data->report_url);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $data->delete();
        return $this->success([], 'Financial Report deleted successfully', 200);
    }
}

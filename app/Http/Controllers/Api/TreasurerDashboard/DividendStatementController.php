<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\DividendStatement;
use App\Models\DividendStatementTitle;
use App\Models\User;
use App\Models\UserDividend;
use App\Models\UserEarning;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DividendStatementController extends Controller
{
    use ApiResponse;

    public function filter(Request $request) {
        $shareHolder = User::where('role', 'share_holder')->where('status', 'active')->paginate();

        if($shareHolder->isEmpty()) {
            return $this->error([], 'No Share Holder found', 200);
        }

        try {
            $shares = 0;

            if($request->has('net_income')) {
                $netIncome = $request->net_income;
            } else {
                $netIncome = 10;
            }

            if($request->has('re_invest')) {
                $reInvest = $request->re_invest;
                $dividend = $netIncome - $reInvest;
            } else {
                $reInvest = 10;
                $dividend = $netIncome;
            }

            if($request->has('total_share')) {
                $totalShare = $request->total_share;
            } else {
                $totalShare = 10;
            }

            $eps = $netIncome / $totalShare;
            $dps = $dividend / $totalShare;

            foreach ($shareHolder as $key => $user) {
                $shares += $user->share_own;

                $userDividend = $dps * $user->share_own;

                $userProfit = $eps * $user->share_own;

                $portfolio_variation = $userProfit - $userDividend;

                $user->setAttribute('dividend_when_calculation', $userDividend);
                $user->setAttribute('portfolio_variation_when_calculation', $portfolio_variation);

                // $userDividend = $user->dividend_amount + ($dps * $user->share_own);
                // $userProfit = $user->profit + ($eps * $user->share_own);
            }
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }

        $response = [
            'share_holders' => $shareHolder,
            'shares' => $shares,
            'eps' => $eps,
        ];

        return $this->success($response, 'Share Holder fetch successfully', 200);
    }


    public function store(Request $request) {
        $shareHolder = User::where('role', 'share_holder')->where('status', 'active')->get();

        if($shareHolder->isEmpty()) {
            return $this->error([], 'No Share Holder found', 200);
        }

        try {
            $shares = 0;

            if($request->has('net_income')) {
                $netIncome = $request->net_income;
            } else {
                $netIncome = 0;
            }

            if($request->has('re_invest')) {
                $reInvest = $request->re_invest;
                $dividend = $netIncome - $reInvest;
            } else {
                $reInvest = 0;
                $dividend = $netIncome;
            }

            $eps = $netIncome / $request->total_share;
            $dps = $dividend / $request->total_share;

            foreach ($shareHolder as $key => $user) {
                $shares += $user->share_own;

                $userDividend = $dps * $user->share_own;

                $userProfit = $eps * $user->share_own;

                $portfolio_variation = $userProfit - $userDividend;

                // $user->setAttribute('dividend_when_calculation', $userDividend);
                // $user->setAttribute('portfolio_variation_when_calculation', $portfolio_variation);

                $user->dividend_amount = $user->dividend_amount + ($dps * $user->share_own);
                $user->profit = $user->profit + ($eps * $user->share_own);
                $user->update();

                UserDividend::create([
                    'user_id' => $user->id,
                    'amount' => $userDividend,
                ]);

                UserEarning::create([
                    'user_id' => $user->id,
                    'amount' => ($user->invest + $user->profit) - $user->dividend_amount,
                ]);
            }
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }

        $response = [
            'share_holders' => $shareHolder,
            'shares' => $shares,
            'eps' => $eps,
        ];

        return $this->success($response, 'Share Holder fetch successfully', 200);
    }


    // public function create(Request $request) {

    //     $validator = Validator::make($request->all(), [
    //         'title' => 'required|string|max:255',
    //         'profit_month' => 'required',
    //         'dividend_amount' => 'required',
    //         'payment_status' => 'required',
    //         'report_url' => 'required|required|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120',
    //     ]);

    //     if ($validator->fails()) {
    //         return $this->error([], $validator->errors()->first(), 422);
    //     }

    //     if ($request->hasFile('report_url')) {
    //         $reportFile                        = $request->file('report_url');
    //         $reportFileName                    = uploadImage($reportFile, 'financial/report');
    //     }

    //     try{
    //         DB::beginTransaction();

    //         $title = DividendStatementTitle::create([
    //             'title' => $request->title,
    //         ]);

    //         $data = DividendStatement::create([
    //             'dividend_statement_title_id' => $title->id,
    //             'profit_month' => $request->profit_month,
    //             'dividend_amount' => $request->dividend_amount,
    //             'payment_status' => $request->payment_status,
    //             'report_url' => $reportFileName,
    //         ]);

    //         DB::commit();
    //         return $this->success($data, 'Dividend Statement created successfully', 200);

    //     }catch (\Exception $e) {
    //         DB::rollBack();
    //         return $this->error([], $e->getMessage(), 500);
    //     }
    // }

    // public function all() {

    //     $data = DividendStatementTitle::with('dividendStatements')->get();

    //     if($data->isEmpty()) {

    //         return $this->error([], 'No Dividend Statement found', 200);
    //     }

    //     return $this->success($data, 'Dividend Statement found successfully', 200);
    // }

    // public function single($id) {

    //     $data = DividendStatementTitle::find($id);

    //     if(!$data) {

    //         return $this->error([], 'No Dividend Statement found', 200);
    //     }

    //     return $this->success($data, 'Dividend Statement found successfully', 200);
    // }

    // public function update(Request $request, $id) {

    //     $validator = Validator::make($request->all(), [

    //         'title' => 'required|string|max:255',

    //     ]);

    //     if ($validator->fails()) {

    //         return $this->error([], $validator->errors()->first(), 422);
    //     }

    //     $data = DividendStatementTitle::find($id);

    //     if (!$data) {

    //         return $this->error([], 'Dividend Statement not found', 200);
    //     }

    //     try{
    //         $data->update([
    //             'title' => $request->title,
    //         ]);

    //         return $this->success($data, 'Dividend Statement updated successfully', 200);

    //     }catch (\Exception $e) {

    //         return $this->error([], $e->getMessage(), 500);
    //     }
    // }

    // public function fileStore(Request $request , $id) {

    //     $validator = Validator::make($request->all(), [
    //         'profit_month' => 'required',
    //         'dividend_amount' => 'required',
    //         'payment_status' => 'required',
    //         'report_url' => 'required|required|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120',
    //     ]);

    //     if ($validator->fails()) {
    //         return $this->error([], $validator->errors()->first(), 422);
    //     }

    //     $data = DividendStatementTitle::find($id);

    //     if (!$data) {

    //         return $this->error([], 'Dividend Statement not found', 200);
    //     }

    //     if ($request->hasFile('report_url')) {
    //         $reportFile                        = $request->file('report_url');
    //         $reportFileName                    = uploadImage($reportFile, 'dividend/report');
    //     }

    //     try{
    //        $file = $data->dividendStatements()->create([
    //             'profit_month' => $request->profit_month,
    //             'dividend_amount' => $request->dividend_amount,
    //             'payment_status' => $request->payment_status,
    //             'report_url' => $reportFileName,
    //         ]);

    //         $response = [
    //             'data' => $data,
    //             'file' => $file
    //         ];

    //         return $this->success($response, 'Dividend Statement created successfully', 200);

    //     }catch (\Exception $e) {

    //         return $this->error([], $e->getMessage(), 500);
    //     }

    // }

    // public function fileDelete($id) {

    //     $data = DividendStatement::find($id);

    //     if (!$data) {

    //         return $this->error([], 'Dividend Statement not found', 200);
    //     }

    //     if($data->report_url) {
    //         $previousImagePath = public_path($data->report_url);
    //         if (file_exists($previousImagePath)) {
    //             unlink($previousImagePath);
    //         }
    //     }

    //     $data->delete();

    //     return $this->success([], 'Dividend Statement deleted successfully', 200);


    // }
}

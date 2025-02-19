<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Models\Properties;
use App\Models\TexDocument;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\MarketAnalysis;
use App\Models\UserProperties;
use App\Models\FinancialReport;
use App\Models\UserTexDocument;
use App\Models\ShareHolderProfit;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\DividendStatementTitle;

class ReportsController extends Controller
{
    use ApiResponse;

    public function FinancialReportAll(Request $request)
    {

        // Query FinancialReport by year
        $query = FinancialReport::query();

        if ($request->has('year')) {

            $query->whereYear('created_at', $request->year);
        }

        $data = $query->get();

        if ($data->isEmpty()) {

            return $this->error([], 'Financial Report not found', 200);
        }

        return $this->success($data, 'Financial Report found successfully', 200);
    }

    public function TaxReportAll()
    {
        $user = auth()->user();

        if (!$user) {

            return $this->error([], 'Unauthorized user', 200);
        }

        // Query FinancialReport by year
        $data = UserTexDocument::with('tex_document')->where('user_id', $user->id)->get();

        if ($data->isEmpty()) {

            return $this->error([], 'Tax Report not found', 200);
        }
        return $this->success($data, 'Tax Report found successfully', 200);
    }

    public function DividendStatementsAll(Request $request)
    {
        $query = DividendStatementTitle::with('dividendStatements');

        if ($request->has('year')) {
            $query->whereYear('created_at', $request->year);
        }

        $data = $query->get();

        if ($data->isEmpty()) {

            return $this->error([], 'Dividend Statement Report not found', 200);
        }

        return $this->success($data, 'Dividend Statement Report found successfully', 200);
    }

    public function getProfits()
    {
        $data = ShareHolderProfit::whereHas('userProfits', function ($query) {
            $query->where('user_id', auth()->user()->id);
        })
            ->select('month', DB::raw('SUM(profit) as total_profit'))
            ->groupBy('month')
            ->get();

        // Format the 'month' field to 'Month, %b %y'
        $data->transform(function ($item) {
            try {
                $cleanedDate = date('Y-m-d H:i:s', strtotime($item->month));
                $item->month = \Carbon\Carbon::parse($cleanedDate)->format('M, y');
            } catch (\Exception $e) {
                $item->month = 'Invalid Date';
            }
            return $item;
        });

        if ($data->isEmpty()) {
            return $this->error([], 'Profits not found', 200);
        }

        return $this->success($data, 'Profits found successfully', 200);
    }

    public function InvestmentReportsChart()
    {
        $data = UserProperties::where('user_id', auth()->user()->id)
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%b, %y") as month'), // 'Dec, 2024'
                DB::raw('SUM(investment) as total_investment')
            )
            ->groupBy(DB::raw('DATE_FORMAT(created_at, "%b, %y")')) // Group by 'Dec, 2024'
            ->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Profits not found', 200);
        }

        return $this->success($data, 'Profits found successfully', 200);
    }
    public function MarketAnalysis(Request $request)
    {
        $query = MarketAnalysis::select(
            DB::raw('month as month'),
            DB::raw('SUM(average_property_value) as total_average_property_value'),
            DB::raw('SUM(profit) as total_profit')
        )
            ->groupBy('month');

        if ($request->has('year')) {

            $query->whereYear('created_at', $request->year);
        }

        $data = $query->get();

        // Check if data is empty
        if ($data->isEmpty()) {
            return $this->error([], 'Market Analysis not found', 200);
        }

        return $this->success($data, 'Market Analysis found successfully', 200);
    }
}

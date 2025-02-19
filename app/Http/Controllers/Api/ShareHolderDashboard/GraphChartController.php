<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Http\Controllers\Controller;
use App\Models\UserDividend;
use App\Models\UserEarning;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class GraphChartController extends Controller
{
    use ApiResponse;

    public function GraphChart(Request $request) {

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User Not Found', 404);
        }

        $userDividend = $user->dividend_amount;
        $userInvest = $user->invest;
        $userProfit = $user->profit;

        $userPortfolio = ($userInvest + $userProfit) - $userDividend;

        $userPortfolioEvaluation = [
            'userDividend' => (int) $userDividend,
            'userPortfolio' => $userPortfolio
        ];

        $query = UserDividend::query();

        if ($request->has('dividend_year')) {
            $query->whereYear('created_at', $request->dividend_year);
        }

        $Dividend_Data = $query->where('user_id', $user->id)->get();

        $query = UserEarning::query();

        if ($request->has('earning_year')) {
            $query->whereYear('created_at', $request->earning_year);
        }

        $Earning_Data = $query->where('user_id', $user->id)->get();

        $response = [
            'userPortfolioEvaluation' => $userPortfolioEvaluation,
            'earning_data' => $Earning_Data,
            'dividend_data' => $Dividend_Data,
        ];

        return $this->success($response, 'Graph Chart Data', 200);
    }
}

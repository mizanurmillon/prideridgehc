<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Http\Controllers\Controller;
use App\Models\UserProfit;
use App\Models\UserProperties;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class TotalCountController extends Controller
{
    use ApiResponse;

    public function count()
    {
        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User Not Found', 200);
        }

        if ($user->role != 'share_holder') {
            return $this->error([], 'You are not authorized to access this route!', 401);
        }

        $total_investment = (int) $user->invest;
        $total_share_own = (int) $user->share_own;
        $total_earning = (int) $user->profit;
        $total_dividend = (int) $user->dividend_amount;
        $total_portfolio_variation = (int) ($total_investment + $total_earning) - $total_dividend;

        $response = [
            'total_investment' => $total_investment,
            'total_share_own' => $total_share_own,
            'total_earning' => $total_earning,
            'total_dividend' => $total_dividend,
            'total_portfolio_variation' => $total_portfolio_variation,
        ];

        return $this->success($response, 'Report fetch Successful!', 200);
    }
}

<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\Properties;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CountController extends Controller
{
    use ApiResponse;

    public function count() {

        $totalInvestment = User::sum('invest');
        $totalProperties = Properties::count();
        $totalShareHolders = User::where('role', 'share_holder')->count();

        $response = [
            'total_investment' => $totalInvestment,
            'total_properties' => $totalProperties,
            'total_shareholders' => $totalShareHolders
        ];
        return $this->success($response, 'Report fetch Successful!', 200);
    }
}

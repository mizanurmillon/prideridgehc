<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Http\Controllers\Controller;
use App\Models\ShareHolderProfit;
use App\Models\User;
use App\Models\UserProfit;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProfitController extends Controller
{
    use ApiResponse;
    public function addProfit(Request $request) {

        $validator = Validator::make($request->all(), [
            'users' => 'required',
            'properties_id' => 'required|integer|exists:properties,id',
            'month' => 'required|string',
            'profit' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $users = json_decode($request->users, true);

        try {
            DB::beginTransaction();

            $profit = ShareHolderProfit::create([
                'properties_id' => $request->properties_id ,
                'month' => $request->month,
                'profit' => $request->profit,
            ]);
            $data = [];
            foreach ($users as $singleUser) {
                $user = User::find($singleUser['user_id']);

                if ($user) {
                    $userProfit = UserProfit::create([
                        'shere_holder_profit_id'=> $profit->id,
                        'user_id'=> $user->id,
                    ]);
                    $data[] = $userProfit;
                }
            }

            $response = [
                'profit' => $profit,
                'user_profit' => $data
            ];

            DB::commit();
            return $this->success($response, 'Report created successfully', '200');

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 500);
        }

    }
}

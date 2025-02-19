<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Enum\Page;
use App\Models\CMS;
use App\Models\User;
use App\Enum\Section;
use App\Traits\ApiResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\ShareHolderMail;
use App\Models\UserProperties;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class InvestmentController extends Controller
{
    use ApiResponse;
    public function investNewUser(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'number' => 'required|numeric',
            'address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {
            DB::beginTransaction();

            $password = Str::random(8);
            $password_hash = Hash::make($password);

            $user = User::create([
                'id_no' => generateCode('User', ''),
                'name'=> $request->name,
                'email'=> $request->email,
                'number'=> $request->number,
                'address'=> $request->address,
                'password'=> $password_hash,
            ]);

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $password
            ];

            Mail::to($request->email)->send(new ShareHolderMail($data));

            $response = [
                'user' => $user,
            ];

            DB::commit();
            return $this->success($response, 'New Share Holder Added!', 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function investOldUser(Request $request) {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'investment' => 'required|integer',
            'date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {
            // Create a new investment record
            $investment = UserProperties::create([
                'user_id' => $request->user_id,
                'investment' => $request->investment,
                'date' => $request->date
            ]);

            // Retrieve the 'share_owed' value from CMS
            $share_owed = CMS::where('page', Page::SHARE->value)
                ->where('section', Section::SHARE_OWNED->value)
                ->first();

            if (!$share_owed || !$share_owed->title) {
                return $this->error([], 'Invalid share data found in CMS.', 422);
            }

            // Calculate the new share_owed value
            $calculated_share_owed = $request->investment / $share_owed->title;

            // Update the user's table with the calculated share_owed value
            $user = User::find($request->user_id);

            $user->share_own = $user->share_own + $calculated_share_owed;
            $user->invest = $user->invest + $request->investment;
            $user->save();

            return $this->success($investment, 'New Investment Added and Share Owed & Investment Updated!', 200);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

}

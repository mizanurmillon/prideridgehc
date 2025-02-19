<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{
    use ApiResponse;

    /**
     * Fetch User data based on user_id
     *
     * @return \Illuminate\Http\JsonResponse  JSON response with success or error.
     */

    public function userData()
    {

        $user = auth()->user();

        if (!$user) {
            return $this->error([], 'User Not Found', 404);
        }
        return $this->success($user, 'User data fetched successfully', '200');
    }

    /**
     * Update User Infromation
     *
     * @param  \Illuminate\Http\Request  $request  The HTTP request with the register query.
     * @return \Illuminate\Http\JsonResponse  JSON response with success or error.
     */

    public function userUpdate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'name' => 'required|string|max:255',
            'number' => 'required|numeric',
            'address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {
            // Find the user by ID
            $user = auth()->user();

            if ($request->hasFile('avatar')) {

                if ($user->avatar) {
                    $previousImagePath = public_path($user->avatar);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }

                $image                        = $request->file('avatar');
                $imageName                    = uploadImage($image, 'User/Avatar');
            } else {
                $imageName = $user->avatar;
            }

            // If user is not found, return an error response
            if (!$user) {
                return $this->error([], "User Not Found", 404);
            }

            $user->name = $request->name;
            $user->email = $request->email;
            $user->number = $request->number;
            $user->address = $request->address;
            $user->avatar = $imageName;

            $user->save();

            return $this->success($user, 'User updated successfully', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Logout the authenticated user's account
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */
    public function logoutUser()
    {

        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            return $this->success([], 'Successfully logged out', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }


    /**
     * Delete the authenticated user's account
     *
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */
    public function deleteUser()
    {
        try {
            // Get the authenticated user
            $user = auth()->user();

            // Delete the user's avatar if it exists
            if ($user->avatar) {
                $previousImagePath = public_path($user->avatar);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            // Delete the user
            $user->delete();

            return $this->success([], 'User deleted successfully', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Change the authenticated user's password
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {
            // Get the authenticated user
            $user = auth()->user();

            // Check if the old password is correct
            if (!Hash::check($request->input('old_password'), $user->password)) {
                return $this->error([], 'Old password is incorrect', 422);
            }

            // Update the user's password
            $user->password = Hash::make($request->input('password'));
            $user->save();

            return $this->success([], 'Password changed successfully', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Get the authenticated user's login history
     *
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */
    public function getLoginHistory()
    {

        $user = auth()->user();

        if (!$user) {
            return $this->error([], "User Not Found", 401);
        }

        $data = LoginHistory::where('user_id', $user->id)->latest()->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Login history not found', 200);
        }

        return $this->success($data, 'Login history fetched successfully', '200');
    }

    /**
     * Verify the two-factor authentication code
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */
    public function twoFactorOnOff(Request $request)
    {

        try {
            // Get the authenticated user
            $user = auth()->user();

            if ($user->two_factor == 1) {
                $user->two_factor = 0;
                $message = 'Two factor authentication turned off';
            } else {
                $user->two_factor = 1;
                $message = 'Two factor authentication turned on';
            }

            $user->save();

            return $this->success($user, $message, '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Update the user's beneficiary
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */
    public function userBeneficiaryUpdated(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'primary_beneficiary' => 'nullable|string',
            'secondary_beneficiary' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {
            // Get the authenticated user
            $user = auth()->user();

            $user->primary_beneficiary = $request->primary_beneficiary;
            $user->secondary_beneficiary = $request->secondary_beneficiary;
            $user->save();

            return $this->success($user, 'Beneficiary updated successfully', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function userPropertyList(Request $request)
    {
        $data = User::select('users.id', 'users.name', 'users.role')
            ->with(['properties' => function ($query) use ($request) {

                if ($request->has('title') && !empty($request->title)) {
                    $query->where('title', 'like', '%' . $request->title . '%');
                }

                $query->with(['shareHolderProfits' => function ($profitQuery) {
                    $profitQuery->selectRaw('properties_id, SUM(profit) as total_profit')
                        ->where('profit', '>', 0)
                        ->groupBy('properties_id');
                }]);
            }])
            ->where('id', auth()->user()->id)
            ->paginate(10);
        if (!$data) {
            return $this->error([], 'Share holder not found', 404);
        }

        return $this->success($data, 'Share holder found successfully', 200);
    }
}

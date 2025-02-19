<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    use ApiResponse;
    public function reviewStore(Request $request) {
        $validator = Validator::make($request->all(), [
            'rating' => 'required',
            'message' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->error([], $validator->errors(), 200);
        }

        $user = auth()->user();
        if (!$user) {
            return $this->error([], 'User not found', 401);
        }

        try {
            $review = new Review();
            $review->user_id = $user->id;
            $review->rating = $request->rating;
            $review->message = $request->message;
            $review->save();
            return $this->success($review, 'Review added successfully', 200);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
    public function reviewAll()
    {
        $review =Review::with('user:id,name,role')->where('status', 'active')->get();
        if ($review->isEmpty()) {
            return $this->error([], 'Review not found', 200);
        }
        return $this->success($review, 'Review fetch Successful!', 200);
    }
}

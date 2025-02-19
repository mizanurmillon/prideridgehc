<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Http\Controllers\Controller;
use App\Models\Vote;
use App\Models\Voting;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VotingController extends Controller
{
    use ApiResponse;
    public function votingAll() {

        $user = auth()->user();

        if(!$user) {
            return $this->error([], "User Not Found", 401);
        }

        $data = Voting::withCount('votes')
            ->with(['voteCandidates' => function ($query) {
                $query->withCount('votes');
            }])
            ->where('status', 'active')
            ->get()
            ->map(function ($voting) use ($user) {

                $hasVoted = $voting->votes()->where('user_id', $user->id)->exists();

                $voting->has_voted = $hasVoted;

                return $voting;
            });

        if ($data->isEmpty()) {
            return $this->error([], 'Voting not found', 200);
        }

        return $this->success($data, 'Voting fetch Successful!', 200);
    }

    public function votingVote(Request $request) {

        $validator = Validator::make($request->all(), [
            'voting_id' => 'required|exists:votings,id',
            'candidate_id' => 'required|exists:vote_candidates,id',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), 'Validation Error', 400);
        }

       $data = Vote::create([
            'user_id' => Auth::user()->id,
            'voting_id' => $request->voting_id,
            'candidate_id' => $request->candidate_id,
        ]);

        return $this->success($data, 'Voting vote Successful!', 200);
    }
}

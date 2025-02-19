<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\VoteCandidate;
use App\Models\Voting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class VotingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Voting::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.votings.edit', ['id' => $data->id]) . '" type="button" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status', 'action'])
                ->make();
        }
        return view('backend.layouts.voting.index');
    }

    public function create()
    {
        return view('backend.layouts.voting.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required',
            'options' => 'required|array',
            'options.*.option' => 'required',

        ]);
        DB::beginTransaction();
        try {
            $voting = Voting::create([
                'title' => $request->title,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);
            foreach ($request->options as $option) {
                $voting->voteCandidates()->create([
                    'name' => $option['option'],
                ]);
            }
            DB::commit();
            return redirect()->route('admin.votings.index')->with('t-success', 'Voting created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $voting = Voting::with('voteCandidates')->findOrFail($id);
        $candidates = VoteCandidate::where('voting_id', $id)->get();
        return view('backend.layouts.voting.edit', compact('voting', 'candidates'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required',
            'options' => 'required|array|min:1',
            'options.*.id' => 'nullable|exists:vote_candidates,id',
            'options.*.option' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Find the voting entry
            $voting = Voting::findOrFail($id);

            // Update voting details
            $voting->update([
                'title' => $request->title,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);

            // Update or create vote candidates
            foreach ($request->options as $option) {
                if($option['option'])
                {
                    $voting->voteCandidates()->updateOrCreate([
                        'name' =>$option['option'],
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.votings.index')->with('t-success', 'Voting updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('t-error', 'Error updating voting: ' . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        try {
            $data = Voting::find($id);
            $data->delete();
            return response()->json([
                't-success' => true,
                'message'   => 'Deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                't-success' => false,
                'message'   => 'Error deleting voting: ' . $e->getMessage(),
            ]);
        }
    }
    public function status($id)
    {
        $data = Voting::find($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }

    public function delete($id)
    {
        try {
            $voting = VoteCandidate::findOrFail($id);
            $voting->delete();
            return response()->json([
                'success' => true,
                'message' => 'Voting deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function result()
    {
        $votes = Voting::withCount('votes')
            ->with(['voteCandidates' => function ($query) {
                $query->withCount('votes');
            }])
            ->where('status', 'active')
            ->get();
            // dd($votes);
        return view('backend.layouts.voting.result',compact('votes'));
    }
}

<?php

namespace App\Http\Controllers\Api\ShareHolderDashboard;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MeetingController extends Controller
{
    use ApiResponse;
    public function meetingAll()
    {
        $meeting = Meeting::with('meeting_documents')->where('status', 'pending')->latest()->get();
        if ($meeting->isEmpty()) {
            return $this->error([], 'Meeting not found', 200);
        }
        return $this->success($meeting, 'Meeting fetch Successful!', 200);
    }

    public function meetingDocument()
    {
        $carrentDate = new Carbon();
        $meeting_document = Meeting::select('id','title')->with('meeting_documents')->whereDate('start_time', '<', $carrentDate)->orWhere('status', 'completed')->get();
        if ($meeting_document->isEmpty()) {
            return $this->error([], 'Meeting not found', 200);
        }
        return $this->success($meeting_document, 'Meeting Document fetch Successful!', 200);

    }
}

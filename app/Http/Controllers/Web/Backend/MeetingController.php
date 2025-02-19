<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Models\MeetingDocument;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MeetingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Meeting::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "completed") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.meetings.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status','action'])
                ->make();
        }
        return view('backend.layouts.meetings.index');
    }

    public function create()
    {
        return view('backend.layouts.meetings.create');
    }

    public function store(Request $request)
    {
        // Validation (uncomment when ready)
        $request->validate([
            'title' => 'required',
            'description' => 'required|max:1000',
            'start_time' => 'required',
            'meeting_link' => 'required',
            'documents' => 'required|array',
            'documents.*.document_name' => 'required|string',
            'documents.*.document_url' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,txt',
        ]);

        try {
            // Create the meeting
            $meeting = Meeting::create([
                'title' => $request->title,
                'description' => $request->description,
                'start_time' => $request->start_time,
                'meeting_link' => $request->meeting_link,
            ]);

            // Handle documents
            if ($request->has('documents') && is_array($request->documents)) {
                foreach ($request->documents as $document) {
                    $file = null;

                    // Check if 'document_url' is uploaded and handle file upload
                    if (isset($document['document_url'])) {
                        $file = uploadImage($document['document_url'], 'meetings');
                    }

                    // Create document record
                    MeetingDocument::create([
                        'meeting_id' => $meeting->id,
                        'document_name' => $document['document_name'],
                        'document_url' => $file,
                    ]);
                }
            }

            return redirect()->route('admin.meetings.index')->with('t-success', 'Meeting created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $meeting = Meeting::with('meeting_documents')->findOrFail($id);
        $meeting_documents = MeetingDocument::where('meeting_id', $id)->get();
        return view('backend.layouts.meetings.edit', compact('meeting','meeting_documents'));
    }

    public function update(Request $request, $id)
    {
        // Validation
        $request->validate([
            'title' => 'required',
            'description' => 'required|max:1000',
            'start_time' => 'required|date',
            'meeting_link' => 'required|url',
            'documents' => 'nullable|array',
            'documents.*.document_name' => 'required|string',
            'documents.*.document_url' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,txt',
        ]);

        try {
            // Find the meeting
            $meeting = Meeting::findOrFail($id);

            // Update the meeting details
            $meeting->update([
                'title' => $request->input('title'),
                'description' => $request->input('description'),
                'start_time' => $request->input('start_time'),
                'meeting_link' => $request->input('meeting_link'),
            ]);
            // Handle documents

            if ($request->has('documents') && is_array($request->documents)) {
                foreach ($request->documents as $key => $document) {
                    $meetingDocument = MeetingDocument::with(['meeting'])->where('id',$key)->first();
                    // Check if 'document_url' is uploaded and handle file upload
                    if (!empty($document['document_url'])) {
                        if($meetingDocument?->document_url)
                        {
                            if (file_exists(public_path($meetingDocument->document_url))) {
                                unlink(public_path($meetingDocument->document_url));
                            }
                        }
                        $file = uploadImage($document['document_url'], 'meetings');

                    }else{
                        $file = $meetingDocument->document_url;
                    }

                    // Update document record
                    MeetingDocument::updateOrCreate(
                        [
                            'meeting_id' => $meeting->id,
                            'document_name' => $document['document_name'],
                            'document_url' => $file,
                        ]
                    );
                }
            }

            return redirect()->route('admin.meetings.index')->with('t-success', 'Meeting updated successfully');
        } catch (\Exception $e) {
            // Log the error for debugging (optional)
            \Log::error('Error updating meeting: ', ['error' => $e->getMessage()]);

            return redirect()->back()->with('error', 'An error occurred while updating the meeting. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            Meeting::findOrFail($id)->delete();
            MeetingDocument::where('meeting_id', $id)->delete();
            return response()->json([
               'success' => true,
               'message' => 'Meeting deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function status($id)
    {
        $data = Meeting::find($id);
        if ($data->status == 'completed') {
            $data->status = 'pending';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Meeting pending.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'completed';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Meeting Completed successfully',
                'data'    => $data,
            ]);
        }
    }

    public function delete($id)
    {
        try {
           $meetingDocument = MeetingDocument::with(['meeting' => function($query){
             $query->with('meeting_documents');
           }])->find($id);
           if(empty($meetingDocument)) {
             return response()->json([
               'success' => false,
               'message' => 'Meeting document not found.',
             ],404);
           }
           if($meetingDocument->meeting->meeting_documents->count() == 1) {
             return response()->json([
               'success' => false,
               'message' => 'Meeting document can not be deleted.',
             ]);
           }
           if (file_exists(public_path($meetingDocument->document_url))) {
             unlink(public_path($meetingDocument->document_url));
           }
           $meetingDocument->delete();
           return response()->json([
             'success' => true,
             'message' => 'Meeting document deleted successfully',
           ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }


}

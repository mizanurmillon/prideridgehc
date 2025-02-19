<?php

namespace App\Http\Controllers\Api\TreasurerDashboard;

use App\Models\User;
use App\Models\TexDocument;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\UserTexDocument;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class TexDocumentController extends Controller
{
    use ApiResponse;

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'users' => 'required|string',
            'title' => 'required',
            'file_path' => 'required|mimes:pdf,doc,docx,ppt,pptx,txt|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        if ($request->hasFile('file_path')) {
            $reportFile                        = $request->file('file_path');
            $reportFileName                    = uploadImage($reportFile, 'tex/document');
        }
        $users = json_decode($request->users, true);

        try {
            DB::beginTransaction();
            $texDocument = TexDocument::create([
                'title' => $request->title,
                'file_path' => $reportFileName,
            ]);

            $data = [];
            foreach ($users as $singleUser) {
                $user = User::find($singleUser['user_id']);

                if ($user) {
                    $userReport = UserTexDocument::create([
                        'tex_document_id'=> $texDocument->id,
                        'user_id'=> $user->id,
                    ]);
                    $data[] = $userReport;
                }
            }

            $response = [
                'report' => $texDocument,
                'user_report' => $data
            ];

            DB::commit();
            return $this->success($response, 'Tex Document created successfully', 200);

        } catch (\Exception $e) {

            DB::rollBack();
            return $this->error($e->getMessage(), 500);
        }

    }

    public function all()
    {
        $texDocuments = TexDocument::all();

        if ($texDocuments->isEmpty()) {
            return $this->error([], 'Tex Document not found', 200);
        }

        return $this->success($texDocuments, 'Tex Document fetch Successful!', 200);
    }

    public function single($id)
    {
        $texDocument = TexDocument::with(['userTexDocument', 'userTexDocument.user:id,name'])->find($id);

        if ($texDocument == null) {
            return $this->error([], 'Tex Document not found', 200);
        }

        return $this->success($texDocument, 'Tex Document fetch Successful!', 200);
    }

    public function update($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'users' => 'required|string',
            'title' => 'required|string|max:255',
            'file_path' => 'mimes:pdf,doc,docx,ppt,pptx,txt|max:5120',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $texDocument = TexDocument::find($id);

        if ($texDocument == null) {
            return $this->error([], 'Tex Document not found', 200);
        }

        $users = json_decode($request->users, true);

        if ($request->hasFile('file_path')) {
            if ($texDocument->file_path) {
                $previousImagePath = public_path($texDocument->file_path);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $reportFile                        = $request->file('file_path');
            $reportFileName                    = uploadImage($reportFile, 'tex/document');
        }else {
            $reportFileName = $texDocument->file_path;
        }

        try {
            $texDocument->update([
                'title' => $request->title,
                'file_path' => $reportFileName,
            ]);
            $texDocument->userTexDocument()->delete();

            $data = [];
            foreach ($users as $singleUser) {
                $user = User::find($singleUser['user_id']);

                if ($user) {
                    $tex_document = UserTexDocument::create([
                        'tex_document_id'=> $texDocument->id,
                        'user_id'=> $user->id,
                    ]);
                    $data[] = $tex_document;
                }
            }

            $response = [
                'tex_document' => $tex_document,
                'user_report' => $data
            ];
            return $this->success($response, 'Tex Document updated successfully', 200);
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    public function destroy($id)
    {
        $texDocument = TexDocument::find($id);

        if ($texDocument == null) {
            return $this->error([], 'Tex Document not found', 404); // Use 404 for not found
        }

        // Delete related UserTexDocument records
        $texDocument->userTexDocument()->delete();

        // Delete the associated file if it exists
        if ($texDocument->file_path) {
            $filePath = public_path($texDocument->file_path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Soft delete the TexDocument
        $texDocument->delete();

        return $this->success([], 'Tex Document deleted successfully', 200);
    }

}

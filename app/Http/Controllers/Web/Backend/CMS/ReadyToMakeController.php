<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;

class ReadyToMakeController extends Controller
{
    public function index()
    {
        $ready_to_make = CMS::where('page', Page::TEAM->value)->where('section', Section::READY_TO_MAKE->value)->first();
        return view('backend.layouts.cms.ready-to-make.index', compact('ready_to_make'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'page_title' => 'required',
            'page_content' => 'required|max:1000',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $ready_to_make = CMS::where('page', Page::TEAM->value)->where('section', Section::READY_TO_MAKE->value)->first();
        if($request->hasFile('image_url')) {
            if($ready_to_make->image_url) {
                $image_path = public_path($ready_to_make->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $ready_to_make->image_url = uploadImage($request->file('image_url'), 'cms/ready_to_make');
            }else{
                $ready_to_make->image_url = $ready_to_make->image_url;
            }
        }
        try {
            CMS::updateOrCreate(
                [
                    'page' => Page::TEAM->value,
                    'section' => Section::READY_TO_MAKE->value,
                ],
                [
                    'page' => Page::TEAM->value,
                    'section' => Section::READY_TO_MAKE->value,
                    'title' => $request->page_title,
                    'description' => $request->page_content,
                    'image_url' => $ready_to_make->image_url,
                ]
            );
            return redirect()->back()->with('t-success', 'Ready to Make Content updated successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('t-error', $th->getMessage());
        }
    }
}

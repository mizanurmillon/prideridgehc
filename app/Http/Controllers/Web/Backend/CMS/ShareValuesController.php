<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enum\Page;
use App\Models\CMS;
use App\Enum\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ShareValuesController extends Controller
{
    public function index()
    {
        $value = CMS::where('page', Page::SHARE->value)->where('section', Section::SHARE_OWNED->value)->first();
        return view('backend.layouts.cms.share_values.index',compact('value'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'share_value' => 'required|numeric',
        ]);
        if($request->input('share_value') <= 0) {
           return redirect()->back()->with('t-error', 'Share Value must be greater than 0.'); 
        }
        CMS::updateOrCreate(
        [
        'page' => Page::SHARE->value,
        'section' => Section::SHARE_OWNED->value
        ],
        [
            'page' => Page::SHARE->value,
            'section' => Section::SHARE_OWNED->value,
            'title' => $request->share_value
        ]);

        return redirect()->back()->with('t-success', 'Share Value updated successfully.');
    }
}

<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class WeyChooseController extends Controller
{
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $data = CMS::where('page', Page::SERVICE->value)->where('section', Section::WHY_CHOOSE_ITEMS->value)->latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image_url', function ($data) {
                    $url = asset($data->image_url);

                    return '<img src="'.$url.'" alt="image" width="50px" height="40">';
                })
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
                              <a href="' . route('admin.cms.why_choose.item.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['status', 'action','image_url'])
                ->make();
        }
        $why_choose = CMS::where('page', Page::SERVICE->value)->where('section', Section::WHY_CHOOSE->value)->first();
        return view('backend.layouts.cms.we_choose.index', compact('why_choose'));
    }

    public function whyChooseUpdate(Request $request)
    {
        $request->validate([
            'title' =>'required',
            'content' =>'required|max:1000',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        $why_choose = CMS::where('page', Page::SERVICE->value)->where('section', Section::WHY_CHOOSE->value)->first();
        if($request->hasFile('image_url')) {
            if($why_choose->image_url) {
                $image_path = public_path($why_choose->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $why_choose->image_url = uploadImage($request->file('image_url'), 'cms/why_choose');
            }else{
                $why_choose->image_url = $why_choose->image_url;
            }
        }
        try {
            CMS::updateOrCreate(
                [
                    'page' => Page::SERVICE->value,
                    'section' => Section::WHY_CHOOSE->value,
                ],
                [
                    'page' => Page::SERVICE->value,
                    'section' => Section::WHY_CHOOSE->value,
                    'title' => $request->title,
                    'short_description' => $request->content,
                    'image_url' => $why_choose->image_url,
                ]);
                return redirect()->route('admin.cms.why_choose.index')->with('t-success', 'Why Choose Section updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function Create()
    {
        return view('backend.layouts.cms.we_choose.create');
    }

    public function Store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'page_title' =>'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if ($request->hasFile('image_url')) {
            $image                        = $request->file('image_url');
            $imageName                    = uploadImage($image, 'cms/why_choose/item');
        }

        try{
            CMS::create([
                'page'=> Page::SERVICE->value,
                'section'=> Section::WHY_CHOOSE_ITEMS->value,
                'title'=> $request->input('page_title'),
                'sub_title' =>$request->sub_title,
                'image_url'=> $imageName,
            ]);
            return redirect()->route('admin.cms.why_choose.index')->with('t-success', 'New Why Choose Item created successfully');
        }catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function whyChooseItemEdit($id)
    {
        $item = CMS::find($id);
        return view('backend.layouts.cms.we_choose.edit', compact('item'));
    }

    public function whyChooseItemUpdate(Request $request, $id)
    {
        $request->validate([
            'page_title' =>'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        $why_choose_item = CMS::where('id', $id)->first();
        if($request->hasFile('image_url')) {
            if($why_choose_item->image_url) {
                $image_path = public_path($why_choose_item->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $why_choose_item->image_url = uploadImage($request->file('image_url'), 'cms/why_choose');
            }else{
                $why_choose_item->image_url = $why_choose_item->image_url;
            }
        }
        try{
            CMS::where('id', $id)->update([
                'page'=> Page::SERVICE->value,
                'section'=> Section::WHY_CHOOSE_ITEMS->value,
                'title'=> $request->input('page_title'),
                'sub_title' =>$request->sub_title,
                'image_url'=> $why_choose_item->image_url,
            ]);
            return redirect()->route('admin.cms.why_choose.index')->with('t-success', 'Why Choose Item updated successfully');
        }catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function whyChooseItemDelete($id)
    {
        $data = CMS::findOrFail($id);
        if ($data->image_url) {
            $previousImagePath = public_path($data->image_url);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }

    public function whyChooseItemStatus($id)
    {
        $data = CMS::findOrFail($id);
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
}

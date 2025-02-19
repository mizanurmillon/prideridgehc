<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class HomeController extends Controller
{
    public function index()
    {
        $home_banner = CMS::where('page', Page::HOME->value)->where('section', Section::HOME_BANNER->value)->first();
        return view('backend.layouts.cms.home_banner.index', compact('home_banner'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'page_title' => 'required',
            'page_content' => 'required|max:1000',
            'button_text' => 'required',
            'button_link' => 'required|url',
            'button_text_one' => 'required',
            'button_link_one' => 'required|url',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $home_banner = CMS::where('page', Page::HOME->value)->where('section', Section::HOME_BANNER->value)->first();

        if($request->hasFile('background_image')) {
            if($home_banner->background_image) {
                $image_path = public_path($home_banner->background_image);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $home_banner->background_image = uploadImage($request->file('background_image'), 'cms/home_banner');
            }else{
                $home_banner->background_image = $home_banner->background_image;
            }
        }

        // Store data in the database
        try {
            CMS::where('page', Page::HOME->value)->where('section', Section::HOME_BANNER->value)->update([
                'page' => Page::HOME->value,
                'section' => Section::HOME_BANNER->value,
                'title' => $request->page_title,
                'description' => $request->page_content,
                'button_text' => $request->button_text,
                'button_link' => $request->button_link,
                'button_text_one' => $request->button_text_one,
                'button_link_one' => $request->button_link_one,
                'background_image' => $home_banner->background_image,
            ]);

            return redirect()->back()->with('t-success', 'Home Banner updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function aboutIndex(Request $request)
    {
        if ($request->ajax()) {
            $data = CMS::Where('page', Page::HOME->value)->Where('section', Section::ABOUT_US_ITEMS->value)->latest();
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
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.cms.home.about_us.item.edit', ['id' => $data->id]) . '" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        $about_us = CMS::where('page', Page::HOME->value)->where('section', Section::ABOUT_US->value)->first();
        return view('backend.layouts.cms.about_us.index', compact('about_us'));
    }

    public function aboutStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'page_title' => 'required',
            'sub_title' => 'required',
            'page_content' => 'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $about_us = CMS::where('page', Page::HOME->value)->where('section', Section::ABOUT_US->value)->first();

        if($request->hasFile('image_url')) {
            if($about_us->image_url) {
                $image_path = public_path($about_us->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $about_us->image_url = uploadImage($request->file('image_url'), 'cms/about_us');
            }else{
                $about_us->image_url = $about_us->image_url;
            }
        }
        try{
            CMS::where('page', Page::HOME->value)->where('section', Section::ABOUT_US->value)->update([
                'page' => Page::HOME->value,
                'section' => Section::ABOUT_US->value,
                'title' => $request->page_title,
                'sub_title' => $request->sub_title,
                'description' => $request->page_content,
                'image_url' => $about_us->image_url,
            ]);
            return redirect()->back()->with('t-success', 'About Us updated successfully.');
        }catch(\Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function aboutItemCreate()
    {
        return view('backend.layouts.cms.about_us.create');
    }

    public function aboutItemStore(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        try {
            CMS::create([
                'page' => Page::HOME->value,
                'section' => Section::ABOUT_US_ITEMS->value,
                'title' => $request->title,
                'status' => 'active',
            ]);
            return redirect()->route('admin.cms.home.about_us.index')->with('t-success', 'About Us Item created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

    }

    public function aboutItemEdit($id)
    {
        $about_us_item = CMS::where('page', Page::HOME->value)->where('section', Section::ABOUT_US_ITEMS->value)->where('id', $id)->first();
        return view('backend.layouts.cms.about_us.edit', compact('about_us_item'));
    }
    public function aboutItemUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        try {
            CMS::where('page', Page::HOME->value)->where('section', Section::ABOUT_US_ITEMS->value)->update([
                'title' => $request->title,
            ]);
            return redirect()->route('admin.cms.home.about_us.index')->with('t-success', 'About Us Item updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function aboutItemDelete($id)
    {
        try {
            CMS::where('page', Page::HOME->value)->where('section', Section::ABOUT_US_ITEMS->value)->where('id', $id)->delete();
            return response()->json(['status' => 'success', 'message' => 'About Us Item deleted successfully.']);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function aboutItemStatus($id)
    {
        $data = CMS::where('page', Page::HOME->value)->where('section', Section::ABOUT_US_ITEMS->value)->where('id', $id)->first();
        if ($data->status == 'inactive') {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        }
    }
}


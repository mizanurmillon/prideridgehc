<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AboutUsController extends Controller
{
    public function index(Request $request)
    {
        $total_amount = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::PROPERTY_SALES->value)->first();
        $total_satisfaction = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::CUSTOMER_SATISFACTION->value)->first();
        $total_transaction = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::PROPERTY_TRANSACTION->value)->first();
        $total_revenue = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::PRICE_REDUCE->value)->first();
        return view('backend.layouts.cms.about_us.sales_and_transactions ',compact('total_amount','total_satisfaction','total_transaction','total_revenue'));
    }

    public function salesUpdate(Request $request)
    {
        $request->validate([
            'total_amount' => 'required',
        ]);

        CMS::updateOrCreate(
        [
        'page' => Page::ABOUT_US->value,
        'section' => Section::PROPERTY_SALES->value
        ],
        [
            'page' => Page::ABOUT_US->value,
            'section' => Section::PROPERTY_SALES->value,
            'title' => $request->total_amount
        ]);

        return redirect()->back()->with('t-success', 'Total Amount updated successfully.');

    }
    public function satisfactionUpdate(Request $request)
    {
        $request->validate([
            'total_satisfaction' => 'required',
        ]);
        CMS::updateOrCreate(
        [
            'page' => Page::ABOUT_US->value,
            'section' => Section::CUSTOMER_SATISFACTION->value
        ],
        [
            'page' => Page::ABOUT_US->value,
            'section' => Section::CUSTOMER_SATISFACTION->value,
            'title' => $request->total_satisfaction
        ]);
        return redirect()->back()->with('t-success', 'Total Satisfaction updated successfully.');
    }

    public function transactionUpdate(Request $request)
    {
        $request->validate([
            'total_transaction' => 'required',
        ]);
        CMS::updateOrCreate(
        [
            'page' => Page::ABOUT_US->value,
            'section' => Section::PROPERTY_TRANSACTION->value,
        ],
        [
            'page' => Page::ABOUT_US->value,
            'section' => Section::PROPERTY_TRANSACTION->value,
            'title' => $request->total_transaction
        ]);
        return redirect()->back()->with('t-success', 'Total Transactions updated successfully.');
    }

    public function revenueUpdate(Request $request)
    {
        $request->validate([
            'total_revenue' => 'required',
        ]);
        CMS::updateOrCreate(
        [
            'page' => Page::ABOUT_US->value,
            'section' => Section::PRICE_REDUCE->value,
        ],
        [
            'page' => Page::ABOUT_US->value,
            'section' => Section::PRICE_REDUCE->value,
            'title' => $request->total_revenue
        ]);
        return redirect()->back()->with('t-success', 'Total Revenue updated successfully.');
    }

    //about_us_welcome_text method for about us welcome text
    public function welcomeIndex()
    {
        $about_us_welcome_text = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::ABOUT_US_WELCOME_TEXT->value)->first();
        return view('backend.layouts.cms.about_us.welcome_text', compact('about_us_welcome_text'));
    }

    public function welcomeStore(Request $request)
    {
        $request->validate([
            'page_title' => 'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $about_us_welcome_text = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::ABOUT_US_WELCOME_TEXT->value)->first();
        if($request->hasFile('image_url')) {
            if($about_us_welcome_text->image_url) {
                $image_path = public_path($about_us_welcome_text->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $about_us_welcome_text->image_url = uploadImage($request->file('image_url'), 'cms/welcome_image');
            }else{
                $about_us_welcome_text->image_url = $about_us_welcome_text->image_url;
            }
        }
        try {
            CMS::updateOrCreate(
                [
                    'page' => Page::ABOUT_US->value,
                    'section' => Section::ABOUT_US_WELCOME_TEXT->value,
                ],
                [
                    'page' => Page::ABOUT_US->value,
                    'section' => Section::ABOUT_US_WELCOME_TEXT->value,
                    'title' => $request->page_title,
                    'description' => $request->page_content,
                    'image_url' => $about_us_welcome_text->image_url,
                ]);
                return redirect()->back()->with('t-success', 'Welcome Text updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    //ourMissionIndex method is deprecated
    public function ourMissionIndex()
    {
        $our_mission = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::OUR_MISSION->value)->first();
        return view('backend.layouts.cms.about_us.our_mission', compact('our_mission'));
    }
    public function ourMissionStore(Request $request)
    {
        $request->validate([
            'page_title' => 'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $our_mission = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::OUR_MISSION->value)->first();
        if($request->hasFile('image_url')) {
            if($our_mission->image_url) {
                $image_path = public_path($our_mission->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $our_mission->image_url = uploadImage($request->file('image_url'), 'cms/mission_image');
            }else{
                $our_mission->image_url = $our_mission->image_url;
            }
        }
        try {
            CMS::updateOrCreate(
                [
                    'page' => Page::ABOUT_US->value,
                    'section' => Section::OUR_MISSION->value,
                ],
                [
                    'page' => Page::ABOUT_US->value,
                    'section' => Section::OUR_MISSION->value,
                    'title' => $request->page_title,
                    'description' => $request->page_content,
                    'image_url' => $our_mission->image_url,
                ]);
                return redirect()->back()->with('t-success', 'Welcome Text updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    //ourVisionIndex method is deprecated
    public function ourVisionIndex()
    {
        $our_vision = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::OUR_VISION->value)->first();
        return view('backend.layouts.cms.about_us.our_vision', compact('our_vision'));
    }

    public function ourVisionStore(Request $request)
    {
        $request->validate([
            'page_title' => 'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $our_vision = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::OUR_VISION->value)->first();
        if($request->hasFile('image_url')) {
            if($our_vision->image_url) {
                $image_path = public_path($our_vision->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $our_vision->image_url = uploadImage($request->file('image_url'), 'cms/mission_image');
            }else{
                $our_vision->image_url = $our_vision->image_url;
            }
        }
        try {
            CMS::updateOrCreate(
                [
                    'page' => Page::ABOUT_US->value,
                    'section' => Section::OUR_VISION->value,
                ],
                [
                    'page' => Page::ABOUT_US->value,
                    'section' => Section::OUR_VISION->value,
                    'title' => $request->page_title,
                    'description' => $request->page_content,
                    'image_url' => $our_vision->image_url,
                ]);
                return redirect()->back()->with('t-success', 'Welcome Text updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    //coreValuesIndex method is deprecated
    public function coreValuesIndex()
    {
        $core_values = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::CORE_VALUES->value)->first();
        return view('backend.layouts.cms.about_us.core_values', compact('core_values'));
    }

    public function coreValuesStore(Request $request)
    {
        $request->validate([
            'page_title' => 'required',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $core_values = CMS::where('page', Page::ABOUT_US->value)->where('section', Section::CORE_VALUES->value)->first();
        if($request->hasFile('image_url')) {
            if($core_values->image_url) {
                $image_path = public_path($core_values->image_url);
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
                $core_values->image_url = uploadImage($request->file('image_url'), 'cms/mission_image');
            }else{
                $core_values->image_url = $core_values->image_url;
            }
        }
        try {
            CMS::updateOrCreate(
                [
                    'page' => Page::ABOUT_US->value,
                    'section' => Section::CORE_VALUES->value,
                ],
                [
                    'page' => Page::ABOUT_US->value,
                    'section' => Section::CORE_VALUES->value,
                    'title' => $request->page_title,
                    'description' => $request->page_content,
                    'image_url' => $core_values->image_url,
                ]);
                return redirect()->back()->with('t-success', 'Welcome Text updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}

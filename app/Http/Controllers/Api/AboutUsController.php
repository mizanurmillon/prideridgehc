<?php

namespace App\Http\Controllers\Api;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    use ApiResponse;
    public function aboutUs()
    {
        $query = CMS::where('page', Page::ABOUT_US)->where('status', 'active');
        foreach (Section::getSales() as $key => $section) {
            $cms[$key] = (clone $query)->where('section', $key)->latest()->take($section['item'])->{$section['type']}();
        }
        if ($cms == null) {
            return $this->error([], 'About Us Page Content not found', 200);
        }
        return $this->success($cms, 'About Us Page Content fetch Successful!', 200);
    }
}

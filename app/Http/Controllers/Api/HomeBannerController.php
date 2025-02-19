<?php

namespace App\Http\Controllers\Api;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeBannerController extends Controller
{
    use ApiResponse;
    public function homeBanner()
    {
        $query = CMS::where('page', Page::HOME)->where('status', 'active');
        foreach (Section::getHome() as $key => $section) {
            $cms[$key] = (clone $query)->where('section', $key)->latest()->take($section['item'])->{$section['type']}();
        }
        if ($cms == null) {
            return $this->error([], 'Home Page Content not found', 200);
        }
        return $this->success($cms, 'Home Page Content fetch Successful!', 200);
    }
}

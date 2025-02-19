<?php

namespace App\Http\Controllers\Api;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Models\Service;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use ApiResponse;
    public function ServiceAll()
    {
        $services = Service::where('status', 'active')->latest()->get();

        if ($services->isEmpty()) {
            return $this->error([], 'Service not found', 200);
        }

        return $this->success($services, 'Service fetch Successful!', 200);
    }

    public function single($slug)
    {
        $data = Service::query()
            ->with('service_images')
            ->where('slug', $slug)
            ->where('status', 'active')
            ->first();

        if ($data == null) {
            return $this->error([], 'Service not found', 200);
        }

        return $this->success($data, 'Service fetch Successful!', 200);
    }

    public function whyChoose()
    {
        $query = CMS::where('page', Page::SERVICE)->where('status', 'active');
        foreach (Section::getWhyChoose() as $key => $section) {
            $cms[$key] = (clone $query)->where('section', $key)->latest()->take($section['item'])->{$section['type']}();
        }
        if ($cms == null) {
            return $this->error([], 'About Us Page Content not found', 200);
        }
        return $this->success($cms, 'About Us Page Content fetch Successful!', 200);
    }
}

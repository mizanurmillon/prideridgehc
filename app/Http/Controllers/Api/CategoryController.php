<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Traits\ApiResponse;
class CategoryController extends Controller
{
    use ApiResponse;
    public function category() {
        $category = BlogCategory::query()
                    ->select(['id','name', 'image_url'])
                    ->where('status', 'active')
                    ->latest()
                    ->take(5)
                    ->get();

        if ($category->isEmpty()) {
            return $this->error([], 'Categorys not found', 404);
        }

        return $this->success($category, 'Categorys retrieved successfully');
    }

    public function categoryAll() {
        $category = BlogCategory::query()
                    ->select(['id','name', 'image_url'])
                    ->where('status', 'active')
                    ->latest()
                    ->get();

        if ($category->isEmpty()) {
            return $this->error([], 'Categorys not found', 404);
        }

        return $this->success($category, 'Categorys retrieved successfully');
    }
}

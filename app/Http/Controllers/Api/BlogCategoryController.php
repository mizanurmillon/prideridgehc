<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class BlogCategoryController extends Controller
{
    use ApiResponse;
    public function BlogCategoryAll()
    {
        $blog_category = BlogCategory::where('status', 'active')->latest()->get();

        if ($blog_category->isEmpty()) {
            return $this->error([], 'Blog Category not found', 200);
        }

        return $this->success($blog_category, 'Blog Category fetch Successful!', 200);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use ApiResponse;
    public function BlogAll(Request $request) {
        $query = Blog::with('user:id,name')->where('status', 'active');

        // Filter based on the 'key' parameter
        if ($request->key == 'latest') {
            $query->latest();
        } elseif ($request->key == 'popular') {
            $query->where('is_popular', 1);
        } elseif (!empty($request->key)) {
            $query->where('blog_category_id', $request->key);
        }

        $blogs = $query->paginate(6);

        if ($blogs->isEmpty()) {
            return $this->error([], 'Blog not found', 200);
        }

        return $this->success($blogs, 'Blog fetch successful!', 200);
    }

    public function single(string $slug) {
        $data = Blog::query()
                ->with(['user:id,name', 'category:id,name'])
                ->where('slug', $slug)
                ->where('status', 'active')
                ->first();

        if ($data == null) {
            return $this->error([], 'Blog not found', 200);
        }

        return $this->success($data, 'Blog fetch Successful!', 200);
    }

    public function related(int $id) {
        $data = Blog::query()
                ->with('user:id,name')
                ->where('blog_category_id', $id)
                ->where('status', 'active')
                ->inRandomOrder()
                ->take(3)
                ->get();

        if ($data == null) {
            return $this->error([], 'Blog not found', 200);
        }

        return $this->success($data, 'Blog fetch Successful!', 200);
    }
}

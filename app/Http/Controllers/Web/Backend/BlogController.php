<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Http\JsonResponse;

class BlogController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {

            $data = Blog::latest();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function ($data) {
                    $page_content       = $data->title;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60) . '...' : $page_content;
                    return '<p>' . $short_page_content . ' </p>';
                })
                ->addColumn('description', function ($data) {
                    $page_content       = $data->description;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60) . '...' : $page_content;
                    return '<p>' . $short_page_content . ' </p>';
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
                ->addColumn('image', function ($data) {
                    $url = asset($data->image);
                    $image       = "<img src='$url' width='50px' height='50px'>";
                    return $image;
                })
                ->addColumn('caregory_id', function ($data) {
                    return '<p>' . $data->category->name . ' </p>';
                })
                ->addColumn('user_id', function ($data) {
                    return '<p>' . $data->user->name . ' </p>';
                })
                ->addColumn('is_popular', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showIs_featuredChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->is_popular == 1) {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.blog_posts.edit', ['id' => $data->id]) . '" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['title', 'status', 'description', 'image', 'action', 'caregory_id', 'user_id', 'is_popular'])
                ->make(true);
        }
        return view('backend.layouts.blog.index');
    }

    public function create() {
        $category = BlogCategory::where('status', 'active')->get();
        return view('backend.layouts.blog.create', compact('category'));
    }

    public function store(Request $request) {

        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'required|image|mimes:png,jpg,jpeg|max:4048',
            'category' => 'required|integer|exists:blog_categories,id',
            'popular' => 'nullable',
        ]);

        try {

            $popular = $request->popular == "on" ? 1 : 0;

            if ($request->hasFile('image')) {
                $image                        = $request->file('image');
                $imageName                    = uploadImage($image, 'Blog');
            }

            Blog::create([
                'blog_category_id'=> $request->input('category'),
                'user_id'=> auth()->user()->id,
                'title'=> $request->input('title'),
                'slug'=> generateUniqueSlug($request->input('title'), 'blogs'),
                'description'=> $request->input('description'),
                'image'=> $imageName,
                'is_popular'=> $popular,
            ]);

            return to_route('admin.blog_posts.index')->with('t-success', 'Blog Created');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id) {
        $data = Blog::findOrFail($id);
        $category = BlogCategory::where('status', 'active')->get();
        return view('backend.layouts.blog.edit', compact('data', 'category'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpg,jpeg|max:4048',
            'category' => 'required|integer|exists:blog_categories,id',
            'popular' => 'nullable',
        ]);

        $data = Blog::findOrFail($id);
        if ($request->hasFile('image')) {

            if ($data->image) {
                $previousImagePath = public_path($data->image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }


            $image                        = $request->file('image');
            $imageName                    = uploadImage($image, 'Blog');
        }else {
            $imageName = $data->image;
        }

        try {
            $popular = $request->popular == "on" ? 1 : 0;
            Blog::where('id', $id)->update([
                'blog_category_id'=> $request->input('category'),
                'user_id'=> auth()->user()->id,
                'title'=> $request->input('title'),
                'slug'=> generateUniqueSlug($request->input('title'), 'blogs'),
                'description'=> $request->input('description'),
                'image'=> $imageName,
                'is_popular'=> $popular,
            ]);

            return to_route('admin.blog_posts.index')->with('t-success', 'Blog Updated');

        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function status(int $id): JsonResponse {
        $data = Blog::findOrFail($id);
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

    public function destroy(int $id): JsonResponse {
        $data = Blog::findOrFail($id);
        if ($data->image) {
            $previousImagePath = public_path($data->image);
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

    public function popular(int $id): JsonResponse {
        $data = Blog::findOrFail($id);
        if ($data->is_popular == 0) {
            $data->is_popular = 1;
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Add to popular Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->is_popular = 0;
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Remove from popular Successfully.',
                'data'    => $data,
            ]);
        }
    }
}

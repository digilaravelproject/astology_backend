<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Services\BlogService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct(
        private readonly BlogService $blogService
    ) {}

    public function index(Request $request)
    {
        $blogs = $this->blogService->getAdminPaginated($request->only(['search', 'status', 'type']));
        $stats = $this->blogService->getAdminStats();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'total' => $stats['total'],
            'active' => $stats['active'],
            'drafts' => $stats['drafts'],
        ]);
    }

    public function create()
    {
        return view('admin.blogs.create', [
            'blog' => new Blog(),
            'languages' => $this->blogService->getActiveLanguages(),
        ]);
    }

    public function store(BlogRequest $request)
    {
        $this->blogService->createBlog($request->validated(), $request->file('blog_image'));

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post created successfully.');
    }

    public function edit($id)
    {
        return view('admin.blogs.create', [
            'blog' => $this->blogService->findById($id),
            'languages' => $this->blogService->getActiveLanguages(),
        ]);
    }

    public function update(BlogRequest $request, $id)
    {
        $blog = $this->blogService->findById($id);
        $this->blogService->updateBlog($blog, $request->validated(), $request->file('blog_image'));

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy($id)
    {
        $blog = $this->blogService->findById($id);
        $this->blogService->deleteBlog($blog);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post deleted successfully.');
    }
}

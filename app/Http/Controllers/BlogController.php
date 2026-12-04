<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class BlogController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Blog::with('user:id,name')->latest()->get(),
        ]);
    }

    public function store(StoreBlogRequest $request): JsonResponse
    {
        Gate::authorize('create', Blog::class);

        $blog = $request->user()->blogs()->create($request->validated());

        return response()->json([
            'message' => 'Blog created successfully',
            'data' => $blog,
        ], 201);
    }

    public function show(Blog $blog): JsonResponse
    {
        return response()->json(['data' => $blog->load('user:id,name')]);
    }

    public function update(UpdateBlogRequest $request, Blog $blog): JsonResponse
    {
        Gate::authorize('update', $blog);

        $blog->update($request->validated());

        return response()->json([
            'message' => 'Blog updated successfully',
            'data' => $blog,
        ]);
    }

    public function destroy(Blog $blog): JsonResponse
    {
        Gate::authorize('delete', $blog);

        $blog->delete();

        return response()->json(['message' => 'Blog deleted successfully']);
    }
}

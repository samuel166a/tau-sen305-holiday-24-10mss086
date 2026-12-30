<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $posts = Post::published()
            ->with(['user', 'category'])
            ->withCount('comments')
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('title', 'like', "%{$term}%")
                      ->orWhere('body', 'like', "%{$term}%");
                });
            })
            ->latest('published_at')
            ->paginate(10);

        return PostResource::collection($posts);
    }

    public function show(Post $post): PostResource|JsonResponse
    {
        if ($post->status !== 'published' && auth('api')->id() !== $post->user_id) {
            return response()->json(['message' => 'Post not found.'], 404);
        }

        $post->load(['user', 'category', 'comments.user']);

        return new PostResource($post);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth('api')->id();
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(5));
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $post = Post::create($data)->load(['user', 'category']);

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdatePostRequest $request, Post $post): PostResource
    {
        $this->authorizeForUser(auth('api')->user(), 'update', $post);

        $data = $request->validated();

        if (isset($data['title']) && $data['title'] !== $post->title) {
            $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(5));
        }

        if (isset($data['status'])) {
            $data['published_at'] = $data['status'] === 'published'
                ? ($post->published_at ?? now())
                : null;
        }

        $post->update($data);

        return new PostResource($post->fresh(['user', 'category']));
    }

    public function destroy(Post $post): JsonResponse
    {
        $this->authorizeForUser(auth('api')->user(), 'delete', $post);
        $post->delete();

        return response()->json(['message' => 'Post deleted successfully.']);
    }
}
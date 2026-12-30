<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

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
            ->paginate(8)
            ->withQueryString();

        return view('posts.index', compact('posts', 'categories'));
    }

    public function dashboard(Request $request): View
    {
        $posts = $request->user()
            ->posts()
            ->with('category')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        return view('posts.dashboard', compact('posts'));
    }

    public function show(Post $post): View
    {
        if ($post->status !== 'published' && auth()->id() !== $post->user_id) {
            abort(404);
        }

        $post->load(['user', 'category', 'comments.user']);

        return view('posts.show', compact('post'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('posts.create', compact('categories'));
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['title']) . '-' . Str::lower(Str::random(5));
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $post = Post::create($data);

        return redirect()->route('posts.show', $post)
            ->with('success', $data['status'] === 'published' ? 'Post published!' : 'Draft saved!');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);
        $categories = Category::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);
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

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);
        $post->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Post deleted successfully.');
    }
}
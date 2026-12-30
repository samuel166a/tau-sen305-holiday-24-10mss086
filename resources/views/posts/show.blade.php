@extends('layouts.app')
@section('title', $post->title)
@section('content')
<article class="max-w-2xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}" class="text-xs font-semibold uppercase tracking-wider text-forest hover:underline">{{ $post->category->name }}</a>
            @if ($post->status === 'draft')
                <span class="px-2.5 py-0.5 text-xs font-medium bg-amber-100 text-amber-900 rounded-full">Draft</span>
            @endif
        </div>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold leading-tight text-ink mt-3">{{ $post->title }}</h1>
        <div class="flex flex-wrap items-center justify-between gap-4 mt-5 pb-6 border-b border-hairline text-sm text-muted">
            <div>By <span class="text-ink font-medium">{{ $post->user->name }}</span> &middot; <span>{{ ($post->published_at ?? $post->created_at)->format('F d, Y') }}</span></div>
            @can('update', $post)
                <div class="flex items-center gap-3 text-xs">
                    <a href="{{ route('posts.edit', $post) }}" class="px-3 py-1.5 border border-hairline rounded hover:bg-white text-ink transition">Edit</a>
                    <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post permanently?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 border border-red-200 text-red-700 rounded hover:bg-red-50 transition">Delete</button>
                    </form>
                </div>
            @endcan
        </div>
    </div>

    <div class="space-y-5 text-[16px] leading-8 text-ink/90 whitespace-pre-line">{{ $post->body }}</div>

    <section class="mt-14 pt-10 border-t border-hairline">
        <h2 class="font-serif text-2xl font-semibold text-ink mb-6">Comments ({{ $post->comments->count() }})</h2>
        @auth
            @if ($post->status === 'published')
                <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-8">
                    @csrf
                    <textarea name="body" rows="3" required placeholder="Share your thoughts on this article..." class="w-full p-3.5 bg-white border border-hairline rounded-lg text-sm focus:outline-none focus:border-forest">{{ old('body') }}</textarea>
                    @error('body') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
                    <div class="flex justify-end mt-2.5">
                        <button type="submit" class="px-4 py-2 bg-forest text-white text-sm font-medium rounded-md hover:bg-forest-dark transition">Post Comment</button>
                    </div>
                </form>
            @endif
        @else
            <div class="border border-hairline bg-white rounded-lg p-5 mb-8 text-sm text-muted">
                <a href="{{ route('login') }}" class="text-forest font-medium hover:underline">Sign in</a> to join the conversation.
            </div>
        @endauth

        <div class="divide-y divide-hairline">
            @forelse ($post->comments()->latest()->get() as $comment)
                <div class="py-5">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <div class="text-sm">
                            <span class="font-medium text-ink">{{ $comment->user->name }}</span>
                            <span class="text-xs text-muted ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        @can('delete', $comment)
                            <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-muted hover:text-red-700 transition">Delete</button>
                            </form>
                        @endcan
                    </div>
                    <p class="text-sm text-ink/85 leading-relaxed">{{ $comment->body }}</p>
                </div>
            @empty
                <p class="text-sm text-muted py-4">No comments yet. Be the first to respond.</p>
            @endforelse
        </div>
    </section>
</article>
@endsection
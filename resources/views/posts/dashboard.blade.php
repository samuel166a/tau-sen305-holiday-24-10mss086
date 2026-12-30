@extends('layouts.app')
@section('title', 'My Posts')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="font-serif text-3xl font-semibold text-ink">My Articles</h1>
        <p class="text-sm text-muted mt-1">Manage your published posts and private drafts.</p>
    </div>
    <a href="{{ route('posts.create') }}" class="px-4 py-2 bg-forest text-white text-sm font-medium rounded-md hover:bg-forest-dark transition">+ New Article</a>
</div>
<div class="border border-hairline bg-white rounded-lg divide-y divide-hairline">
    @forelse ($posts as $post)
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 text-xs">
                    <span class="uppercase font-semibold tracking-wider text-forest">{{ $post->category->name }}</span>
                    <span>&middot;</span>
                    <span class="px-2 py-0.5 rounded-full font-medium {{ $post->status === 'published' ? 'bg-forest/10 text-forest-dark' : 'bg-amber-100 text-amber-900' }}">{{ ucfirst($post->status) }}</span>
                </div>
                <h2 class="font-serif text-xl font-semibold text-ink mt-1">
                    <a href="{{ route('posts.show', $post) }}" class="hover:text-forest transition">{{ $post->title }}</a>
                </h2>
                <p class="text-xs text-muted mt-1">Updated {{ $post->updated_at->diffForHumans() }} &middot; {{ $post->comments_count }} comments</p>
            </div>
            <div class="flex items-center gap-3 text-xs shrink-0">
                <a href="{{ route('posts.edit', $post) }}" class="px-3 py-1.5 border border-hairline rounded hover:bg-paper text-ink transition">Edit</a>
                <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this article?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 border border-red-200 text-red-700 rounded hover:bg-red-50 transition">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="p-10 text-center">
            <p class="text-sm text-muted">You haven't written any articles yet.</p>
            <a href="{{ route('posts.create') }}" class="inline-block mt-3 text-sm text-forest font-medium hover:underline">Write your first article &rarr;</a>
        </div>
    @endforelse
</div>
<div class="mt-6">{{ $posts->links() }}</div>
@endsection
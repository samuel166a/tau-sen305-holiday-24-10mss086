@extends('layouts.app')
@section('title', 'Home')
@section('content')
    <div class="max-w-xl mx-auto">
        <form method="GET" action="{{ route('posts.index') }}" class="relative">
            @if (request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
            <svg class="w-4 h-4 text-muted absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles, topics, or keywords..." class="w-full pl-11 pr-20 py-2.5 bg-white border border-hairline rounded-lg text-sm focus:outline-none focus:border-forest">
            @if (request('search'))
                <a href="{{ route('posts.index', request()->only('category')) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-muted hover:text-ink">Clear</a>
            @endif
        </form>
    </div>

    <div class="flex flex-wrap items-center justify-center gap-2 mt-5 mb-10">
        <a href="{{ route('posts.index', request()->only('search')) }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium border transition {{ !request('category') ? 'bg-stone-200/80 border-stone-300 text-ink' : 'bg-white border-hairline text-muted hover:text-ink' }}">All</a>
        @foreach ($categories as $category)
            <a href="{{ route('posts.index', array_merge(request()->only('search'), ['category' => $category->slug])) }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium border transition {{ request('category') === $category->slug ? 'bg-forest text-white border-forest' : 'bg-white border-hairline text-muted hover:text-ink' }}">{{ $category->name }}</a>
        @endforeach
    </div>

    @if ($posts->count())
        <div class="grid grid-cols-1 md:grid-cols-2 border-t border-l border-hairline bg-white rounded-lg overflow-hidden">
            @foreach ($posts as $post)
                <article class="p-7 border-r border-b border-hairline flex flex-col justify-between hover:bg-paper/60 transition">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}" class="text-[11px] font-semibold uppercase tracking-wider text-forest hover:underline">{{ $post->category->name }}</a>
                            <span class="text-xs text-muted">{{ ($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                        </div>
                        <h2 class="font-serif text-2xl font-semibold leading-snug text-ink">
                            <a href="{{ route('posts.show', $post) }}" class="hover:text-forest transition">{{ $post->title }}</a>
                        </h2>
                        <p class="text-xs text-muted mt-2">By <span class="text-ink font-medium">{{ $post->user->name }}</span></p>
                        <p class="text-sm text-muted leading-relaxed mt-3">{{ \Illuminate\Support\Str::limit(strip_tags($post->body), 160) }}</p>
                    </div>
                    <div class="flex items-center justify-between mt-6 pt-4 border-t border-hairline/70 text-xs text-muted">
                        <span>{{ $post->comments_count }} {{ \Illuminate\Support\Str::plural('comment', $post->comments_count) }}</span>
                        <a href="{{ route('posts.show', $post) }}" class="text-forest font-medium hover:underline">Read article &rarr;</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
    @else
        <div class="border border-hairline bg-white rounded-lg p-12 text-center">
            <p class="font-serif text-xl text-ink">No articles found</p>
            <p class="text-sm text-muted mt-1">Try adjusting your search or selecting another category.</p>
            <a href="{{ route('posts.index') }}" class="inline-block mt-4 text-sm text-forest font-medium hover:underline">View all articles</a>
        </div>
    @endif
@endsection
@extends('layouts.app')
@section('title', 'Edit Post')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="font-serif text-3xl font-semibold text-ink mb-6">Edit article</h1>
    <form method="POST" action="{{ route('posts.update', $post) }}" class="border border-hairline bg-white p-7 rounded-lg space-y-5">
        @csrf @method('PUT')
        <div>
            <label for="title" class="block text-sm font-medium text-ink mb-1.5">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
            @error('title') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="category_id" class="block text-sm font-medium text-ink mb-1.5">Category</label>
                <select id="category_id" name="category_id" required class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-ink mb-1.5">Status</label>
                <select id="status" name="status" required class="w-full px-3.5 py-2.5 border border-hairline rounded-md bg-paper text-sm focus:outline-none focus:border-forest">
                    <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
                @error('status') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label for="body" class="block text-sm font-medium text-ink mb-1.5">Article Body</label>
            <textarea id="body" name="body" rows="10" required class="w-full p-3.5 border border-hairline rounded-md bg-paper text-sm leading-relaxed focus:outline-none focus:border-forest">{{ old('body', $post->body) }}</textarea>
            @error('body') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
        </div>
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('posts.show', $post) }}" class="px-4 py-2 text-sm text-muted hover:text-ink">Cancel</a>
            <button type="submit" class="px-5 py-2 bg-forest text-white text-sm font-medium rounded-md hover:bg-forest-dark transition">Update Article</button>
        </div>
    </form>
</div>
@endsection
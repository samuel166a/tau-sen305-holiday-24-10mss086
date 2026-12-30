<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): JsonResponse
    {
        if ($post->status !== 'published') {
            return response()->json(['message' => 'You can only comment on published posts.'], 403);
        }

        $comment = $post->comments()->create([
            'user_id' => auth('api')->id(),
            'body' => $request->validated()['body'],
        ])->load('user');

        return (new CommentResource($comment))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $this->authorizeForUser(auth('api')->user(), 'delete', $comment);
        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully.']);
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class CommentController extends Controller
{
    # коментарі конкретної задачі (GET /api/tasks/{task}/comments)
    public function index(Task $task): AnonymousResourceCollection
    {
        return CommentResource::collection(
            $task->comments()->orderBy('id')->paginate(15)
        );
    }

    # коментар (POST /api/tasks/{task}/comments)
    public function store(StoreCommentRequest $request, Task $task): CommentResource
    {
        # task_id підставляється автоматично
        $comment = $task->comments()->create($request->validated());

        return new CommentResource($comment);
    }

    # конкретний коментар
    public function show(Comment $comment): CommentResource
    {
        return new CommentResource($comment);
    }

    # оновлення коментаря
    public function update(UpdateCommentRequest $request, Comment $comment): CommentResource
    {
        $comment->update($request->validated());

        return new CommentResource($comment);
    }

    # видалення коментаря
    public function destroy(Comment $comment): Response
    {
        $comment->delete();

        return response()->noContent();
    }
}

<?php

namespace App\Http\Controllers;

use App\Events\TaskCreated;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    # зв'язки, які можна підвантажити через ?include=
    private const ALLOWED_INCLUDES = ['project', 'comments'];

    # список задач із пагінацією (GET /api/tasks?include=project,comments)
    public function index(Request $request): AnonymousResourceCollection
    {
        $tasks = Task::with($this->includes($request))
            ->orderBy('id')
            ->paginate(15);

        return TaskResource::collection($tasks);
    }

    # створення задачі
    public function store(StoreTaskRequest $request): TaskResource
    {
        $task = Task::create($request->validated());

        # подія викликає слухача NotifyAssignee 
        TaskCreated::dispatch($task);

        return new TaskResource($task);
    }

    # деталі задачі (GET /api/tasks/{id}?include=comments)
    public function show(Request $request, Task $task): TaskResource
    {
        $task->load($this->includes($request));

        return new TaskResource($task);
    }

    # оновлення задачі (PUT/PATCH)
    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task->update($request->validated());

        return new TaskResource($task);
    }

    # видалення задачі
    public function destroy(Task $task): Response
    {
        $task->delete();

        return response()->noContent();
    }

    # з параметра include залишаємо лише дозволені зв'язки
    private function includes(Request $request): array
    {
        $requested = explode(',', (string) $request->query('include', ''));

        return array_values(array_intersect(self::ALLOWED_INCLUDES, $requested));
    }
}
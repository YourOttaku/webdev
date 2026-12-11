<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\ExternalTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    # впровадження через інжект
    public function __construct(private ExternalTaskService $service)
    {
    }

    # перегляд зовн. задач
    public function index(Request $request): JsonResponse
    {
        $request->validate(['limit' => ['nullable', 'integer', 'min:1', 'max:200']]);

        $limit = $request->filled('limit') ? $request->integer('limit') : null;

        return $this->respond($this->service->getExternalTasks($limit));
    }

    #одна зовн. задача
    public function show(int $id): JsonResponse
    {
        return $this->respond($this->service->getExternalTaskById($id));
    }

    # зберігання задачі на зовн. сервер
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'completed' => ['required', 'boolean'],
            'userId' => ['required', 'integer', 'min:1'],
        ]);

        return $this->respond($this->service->sendTaskData($data));
    }

    # експорт задачі у трекер
    public function export(Task $task): JsonResponse
    {
        return $this->respond($this->service->sendTaskData([
            'title' => $task->title,
            'completed' => $task->status === 'done',
            'userId' => $task->author_id,
        ]));
    }

    # перетворення у jsonresponse
    private function respond(array $result): JsonResponse
    {
        if ($result['success']) {
            return response()->json(['data' => $result['data']], $result['status']);
        }

        # помилки
        $code = match (true) {
            $result['status'] === 404 => 404,
            $result['status'] === null => 503,
            default => 502,
        };

        return response()->json(['message' => $result['error']], $code);
    }
}
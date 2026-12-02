<?php

namespace App\Observers;

use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    # створення задачі
    public function created(Task $task): void
    {
        Log::info('TaskObserver: задачу створено', [
            'id' => $task->id,
            'title' => $task->title,
        ]);
    }

    # оновлення задачі
    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            Log::info('TaskObserver: змінено статус задачі', [
                'id' => $task->id,
                'old_status' => $task->getOriginal('status'),
                'new_status' => $task->status,
            ]);
        }
    }

    # видалення задачі
    public function deleted(Task $task): void
    {
        Log::info('TaskObserver: задачу видалено', [
            'id' => $task->id,
            'title' => $task->title,
        ]);
    }
}
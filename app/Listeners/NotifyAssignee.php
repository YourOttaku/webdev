<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        # виконавця не призначено - сповіщати нікого
        if ($task->assigned_to === null) {
            return;
        }

        # імітація сповіщення
        Log::info('NotifyAssignee: задачу призначено виконавцю', [
            'task_id' => $task->id,
            'title' => $task->title,
            'user_id' => $task->assigned_to,
            'user_name' => $task->assignee?->name,
        ]);
    }
}
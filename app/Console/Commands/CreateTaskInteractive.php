<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'New task creator';

    public function handle(): int
    {
        # ask(): текстові поля 
        $title = $this->ask('Task name');
        $description = $this->ask('Description(can be skipped)');
        $projectId = $this->ask('Project ID');
        $dueDate = $this->ask('Deadline, YYYY-MM-DD HH:MM (can be skipped)');
        $assignedTo = $this->ask('performers ID (can be skipped)');

        # choice(): вибір статусу
        $status = $this->choice('Status', ['new', 'in_progress', 'done'], 'new');

        # перевірка введених даних тими самими правилами, що й в API
        $validator = Validator::make([
            'title' => $title,
            'description' => $description,
            'project_id' => $projectId,
            'due_date' => $dueDate,
            'assigned_to' => $assignedTo,
            'status' => $status,
        ], [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'status' => ['required', 'in:new,in_progress,done'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        # confirm(): підтвердження збереження
        if (! $this->confirm('save?', true)) {
            $this->warn('cancelled creating task');

            return self::SUCCESS;
        }

        # автора в запиті немає, тому беремо власника проєкту
        $project = Project::findOrFail((int) $projectId);

        # збереження через модель: спрацює TaskObserver (created)
        $task = Task::create([
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'project_id' => $project->id,
            'author_id' => $project->user_id,
            'assigned_to' => $assignedTo !== null ? (int) $assignedTo : null,
            'due_date' => $dueDate,
        ]);

        # подія не викликається моделлю автоматично, тому запускаємо її вручну
        TaskCreated::dispatch($task);

        $this->info("task created, ID: {$task->id}");

        return self::SUCCESS;
    }
}
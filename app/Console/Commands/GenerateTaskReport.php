<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    # опція --project_id= фільтрації за проєктом
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'prints report with tasklist';

    public function handle(): int
    {
        $projectId = $this->option('project_id');

        # опція передана, але це не число
        if ($projectId !== null && ! ctype_digit((string) $projectId)) {
            $this->error('project_id must be int number');

            return self::FAILURE;
        }

        $tasks = Task::query()
            ->when($projectId !== null, fn ($query) => $query->where('project_id', (int) $projectId))
            ->orderBy('id')
            ->get();

        # задач немає (
        if ($tasks->isEmpty()) {
            $this->warn(
                $projectId !== null
                    ? "task with this ID {$projectId} not found"
                    : 'no task found'
            );

            return self::SUCCESS;
        }

        $this->info("found tasks: {$tasks->count()}");

        $rows = $tasks->map(fn (Task $task) => [
            $task->id,
            $task->title,
            $task->status,
            $task->due_date?->format('Y-m-d H:i') ?? '-',
        ])->all();

        $this->table(['ID', 'Name', 'Status', 'Deadline'], $rows);

        return self::SUCCESS;
    }
}
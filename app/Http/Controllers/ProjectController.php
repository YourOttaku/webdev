<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    # список проєктів із пагінацією
    public function index(): AnonymousResourceCollection
    {
        return ProjectResource::collection(
            Project::orderBy('id')->paginate(15)
        );
    }

    # створення проєкту
    public function store(StoreProjectRequest $request): ProjectResource
    {
        $project = Project::create($request->validated());

        return new ProjectResource($project);
    }

    # конкретний проєкт (GET /api/projects/{id}?include=tasks)
    public function show(Request $request, Project $project): ProjectResource
    {
        $includes = explode(',', (string) $request->query('include', ''));

        if (in_array('tasks', $includes, true)) {
            $project->load('tasks');
        }

        return new ProjectResource($project);
    }

    # оновлення проєкту
    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        $project->update($request->validated());

        return new ProjectResource($project);
    }

    # видалення проєкту
    public function destroy(Project $project): Response
    {
        $project->delete();

        return response()->noContent();
    }
}

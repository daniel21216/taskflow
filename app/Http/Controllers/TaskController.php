<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Notifications\TaskCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Task::class);

        $status = TaskStatus::tryFrom((string) $request->query('status'));
        $search = trim((string) $request->query('q'));

        $tasks = $request->user()->tasks()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $counts = $request->user()->tasks()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('tasks.index', [
            'tasks' => $tasks,
            'counts' => $counts,
            'currentStatus' => $status,
            'search' => $search,
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Task::class);

        return view('tasks.create', [
            'task' => new Task([
                'status' => TaskStatus::Todo,
                'priority' => TaskPriority::Medium,
            ]),
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        Gate::authorize('create', Task::class);

        $task = $request->user()->tasks()->create($request->validated());

        $request->user()->notify(new TaskCreated($task));

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Задача создана.');
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        return view('tasks.show', ['task' => $task]);
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        return view('tasks.edit', ['task' => $task]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);

        $task->update($request->validated());

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Изменения сохранены.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Задача удалена.');
    }

    public function complete(Task $task)
    {
        Gate::authorize('update', $task);

        $task->update(['status' => TaskStatus::Done]);

        return back()->with('success', 'Задача отмечена как выполненная.');
    }
}

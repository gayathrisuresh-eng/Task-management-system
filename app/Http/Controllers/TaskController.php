<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Query string-la irundhu safe-ah padikkum (array, romba neelam ellaam handle)
        $read = function (string $key, int $max = 50) use ($request): string {
            $value = $request->query($key);

            return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
        };

        $filters = [
            'search'   => $read('search', 100),
            'status'   => $read('status'),
            'priority' => $read('priority'),
            'category' => $read('category'),
            'due'      => $read('due'),
            'sort'     => $read('sort'),
        ];

        $tasks = $user->tasks()
            ->with('category')
            ->search($filters['search'])
            ->withStatus($filters['status'])
            ->withPriority($filters['priority'])
            ->inCategory($filters['category'])
            ->dueFilter($filters['due'])
            ->orderedBy($filters['sort'])
            ->paginate(10)
            ->withQueryString();

        // Last page-la irundha elaa tasks-um delete aana, last valid page-ku anuppum
        if ($tasks->isEmpty() && $tasks->currentPage() > 1) {
            return redirect()->route('tasks.index', array_merge(
                $request->query(),
                ['page' => $tasks->lastPage()]
            ));
        }

        // Tab counts (filters-ah ignore pannum): 1 query, GROUP BY
        $counts = $user->tasks()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'all'         => (int) $counts->sum(),
            'todo'        => (int) ($counts['todo'] ?? 0),
            'in_progress' => (int) ($counts['in_progress'] ?? 0),
            'done'        => (int) ($counts['done'] ?? 0),
        ];

        $categories = $user->categories()->orderBy('name')->get();

        $hasFilters = collect($filters)->except('sort')->filter()->isNotEmpty();

        return view('tasks.index', compact('tasks', 'categories', 'filters', 'stats', 'hasFilters'));
    }

    public function store(TaskRequest $request)
    {
        $request->user()->tasks()->create($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task create aayiduchu.');
    }

    public function update(TaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return redirect()
            ->back(fallback: route('tasks.index'))
            ->with('success', 'Task update aayiduchu.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->back(fallback: route('tasks.index'))
            ->with('success', 'Task delete aayiduchu.');
    }

        public function toggle(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $task->update([
            'status' => $task->status === 'done' ? 'todo' : 'done',
        ]);

        $message = $task->status === 'done'
            ? 'Task complete aayiduchu. 🎉'
            : 'Task thirumba open aayiduchu.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'task'    => $this->taskPayload($task),
                'stats'   => $this->statusStats($request->user()),
            ]);
        }

        return back()->with('success', $message);
    }
    public function updateStatus(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Task::STATUSES))],
        ]);

        $task->update(['status' => $data['status']]);

        return response()->json([
            'message' => 'Moved to ' . Task::STATUSES[$task->status],
            'task'    => $this->taskPayload($task),
            'stats'   => $this->statusStats($request->user()),
        ]);
    }
    private function statusStats(User $user): array
    {
        $counts = $user->tasks()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $todo = (int) ($counts['todo'] ?? 0);
        $inProgress = (int) ($counts['in_progress'] ?? 0);
        $done = (int) ($counts['done'] ?? 0);

        return [
            'all'         => $todo + $inProgress + $done,
            'todo'        => $todo,
            'in_progress' => $inProgress,
            'done'        => $done,
            'open'        => $todo + $inProgress,
        ];
    }

    private function taskPayload(Task $task): array
    {
        return [
            'id'           => $task->id,
            'status'       => $task->status,
            'status_label' => Task::STATUSES[$task->status],
            'status_badge' => $task->statusBadge(),
            'is_done'      => $task->status === 'done',
            'is_overdue'   => $task->isOverdue(),
            'due_label'    => $task->dueLabel(),
        ];
    }
}
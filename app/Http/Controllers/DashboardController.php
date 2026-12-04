<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = today();

        /* ---------- Status counts (1 query) ---------- */
        $counts = $user->tasks()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $todo = (int) ($counts['todo'] ?? 0);
        $inProgress = (int) ($counts['in_progress'] ?? 0);
        $done = (int) ($counts['done'] ?? 0);
        $all = $todo + $inProgress + $done;

        $stats = [
            'all'         => $all,
            'todo'        => $todo,
            'in_progress' => $inProgress,
            'done'        => $done,
            'open'        => $todo + $inProgress,
            'overdue'     => $user->tasks()->dueFilter('overdue')->count(),
            'due_today'   => $user->tasks()->where('status', '!=', 'done')->dueFilter('today')->count(),
            'completion'  => $all > 0 ? (int) round($done / $all * 100) : 0,
        ];

        /* ---------- Completed in last 7 days ---------- */
        $start = $today->copy()->subDays(6);

        $doneByDay = $user->tasks()
            ->where('status', 'done')
            ->where('completed_at', '>=', $start->copy()->startOfDay())
            ->selectRaw('DATE(completed_at) AS day, COUNT(*) AS total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $weekLabels = [];
        $weekValues = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $weekLabels[] = $day->format('D j');
            $weekValues[] = (int) ($doneByDay[$day->toDateString()] ?? 0);
        }

        /* ---------- Tasks by category ---------- */
        $byCategory = $user->categories()
            ->withCount('tasks')
            ->get()
            ->where('tasks_count', '>', 0)
            ->sortByDesc('tasks_count')
            ->values();

        $catLabels = $byCategory->pluck('name')->all();
        $catValues = $byCategory->pluck('tasks_count')->map(fn ($n) => (int) $n)->all();
        $catColors = $byCategory->pluck('color')->all();

        $uncategorised = $user->tasks()->whereNull('category_id')->count();
        if ($uncategorised > 0) {
            $catLabels[] = 'No category';
            $catValues[] = $uncategorised;
            $catColors[] = '#64748B';
        }

        /* ---------- Open tasks by priority ---------- */
        $priorityCounts = $user->tasks()
            ->where('status', '!=', 'done')
            ->selectRaw('priority, COUNT(*) AS total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $priorities = [];
        foreach (['high' => 'danger', 'medium' => 'warning', 'low' => 'success'] as $key => $color) {
            $count = (int) ($priorityCounts[$key] ?? 0);
            $priorities[] = [
                'label'   => Task::PRIORITIES[$key],
                'count'   => $count,
                'percent' => $stats['open'] > 0 ? (int) round($count / $stats['open'] * 100) : 0,
                'color'   => $color,
            ];
        }

        /* ---------- Lists ---------- */
        $upcoming = $user->tasks()
            ->with('category')
            ->where('status', '!=', 'done')
            ->whereNotNull('due_date')
            ->orderBy('due_date')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $recentDone = $user->tasks()
            ->with('category')
            ->where('status', 'done')
            ->whereNotNull('completed_at')
            ->orderByDesc('completed_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        /* ---------- Chart payload (JS-ku) ---------- */
        $chart = [
            'week' => [
                'labels' => $weekLabels,
                'values' => $weekValues,
            ],
            'status' => [
                'labels' => ['To Do', 'In Progress', 'Done'],
                'values' => [$todo, $inProgress, $done],
            ],
            'categories' => [
                'labels' => $catLabels,
                'values' => $catValues,
                'colors' => $catColors,
            ],
        ];

        /* ---------- Greeting ---------- */
        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $firstName = Str::title(Str::before($user->name, ' '));

        return view('dashboard.index', [
            'stats'      => $stats,
            'chart'      => $chart,
            'weekTotal'  => array_sum($weekValues),
            'priorities' => $priorities,
            'upcoming'   => $upcoming,
            'recentDone' => $recentDone,
            'greeting'   => $greeting,
            'firstName'  => $firstName,
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class BoardController extends Controller
{
    private const PER_COLUMN = 30;

    public function index(Request $request)
    {
        $user = $request->user();

        $raw = $request->query('category');
        $category = is_string($raw) ? mb_substr(trim($raw), 0, 20) : '';

        $totals = $user->tasks()
            ->inCategory($category)
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $columns = [];
        foreach (Task::STATUSES as $status => $label) {
            $query = $user->tasks()
                ->with('category')
                ->withStatus($status)
                ->inCategory($category);

            $query = $status === 'done'
                ? $query->orderByDesc('completed_at')->orderByDesc('id')
                : $query->orderedBy('due');

            $columns[$status] = [
                'label' => $label,
                'total' => (int) ($totals[$status] ?? 0),
                'tasks' => $query->limit(self::PER_COLUMN)->get(),
            ];
        }

        $categories = $user->categories()->orderBy('name')->get();

        return view('board.index', compact('columns', 'categories', 'category'));
    }
}
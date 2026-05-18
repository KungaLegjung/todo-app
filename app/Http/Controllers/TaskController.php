<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    // Show tasks for a specific date
    public function index(Request $request)
    {
        $date  = $request->get('date', today()->toDateString());
        $date  = Carbon::parse($date);
        $tasks = Task::forDate($date)->orderBy('due_time')->get();

        return view('tasks.index', compact('tasks', 'date'));
    }

    // Save a new task
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|max:255',
            'due_date' => 'required|date',
            'due_time' => 'nullable',
            'comment'  => 'nullable|max:500',
        ]);

        Task::create([
            'title'    => $request->title,
            'due_date' => $request->due_date,
            'due_time' => $request->due_time ?: null,
            'comment'  => $request->comment  ?: null,
        ]);

        return redirect('/tasks?date=' . $request->due_date);
    }

    // Toggle complete / incomplete
    public function update(Task $task)
    {
        $task->update(['completed' => !$task->completed]);
        return redirect('/tasks?date=' . $task->due_date);
    }

    // Delete a task
    public function destroy(Task $task)
    {
        $due_date = $task->due_date;
        $task->delete();
        return redirect('/tasks?date=' . $due_date);
    }

    // Monthly summary
    public function monthly(Request $request)
    {
        $year  = $request->get('year',  today()->year);
        $month = $request->get('month', today()->month);

        $current = Carbon::create($year, $month, 1);

        $completedTasks = Task::forMonth($year, $month)->get();

        $tasksByDay = $completedTasks->groupBy(function ($task) {
            return Carbon::parse($task->due_date)->day;
        });

        $allTasks = Task::whereYear('due_date', $year)
                        ->whereMonth('due_date', $month)
                        ->get()
                        ->groupBy(function ($task) {
                            return Carbon::parse($task->due_date)->day;
                        });

        return view('tasks.monthly', compact(
            'current', 'tasksByDay', 'allTasks', 'year', 'month'
        ));
    }
}
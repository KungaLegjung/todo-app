<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Tasks</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .container { max-width: 680px; margin: 0 auto; }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px;
            padding: 28px 30px;
            color: white;
            margin-bottom: 24px;
            box-shadow: 0 8px 32px rgba(102,126,234,0.3);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .header h1 { font-size: 24px; font-weight: 700; }

        .monthly-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .monthly-btn:hover { background: rgba(255,255,255,0.3); }

        .date-nav {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .date-nav a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 22px;
        }

        .date-nav a:hover { color: white; }

        .date-nav input[type="date"] {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            flex: 1;
        }

        .date-nav input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }

        .stats {
            display: flex;
            gap: 12px;
            margin-bottom: 14px;
        }

        .stat {
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 10px 16px;
            flex: 1;
            text-align: center;
        }

        .stat-num { font-size: 22px; font-weight: 700; }
        .stat-label { font-size: 11px; opacity: 0.8; text-transform: uppercase; }

        .progress-wrap {
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            height: 6px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: white;
            border-radius: 20px;
            transition: width 0.4s ease;
        }

        /* Add form */
        .add-form {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .add-form h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .form-row-full {
            margin-bottom: 10px;
        }

        .add-form input[type="text"],
        .add-form input[type="date"],
        .add-form input[type="time"],
        .add-form textarea {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid #e8eaed;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: border 0.2s;
            font-family: 'Segoe UI', sans-serif;
            color: #333;
        }

        .add-form input:focus,
        .add-form textarea:focus {
            border-color: #667eea;
        }

        .add-form textarea {
            resize: vertical;
            min-height: 70px;
        }

        .form-label {
            font-size: 12px;
            color: #888;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .btn-add {
            width: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-add:hover { opacity: 0.9; }

        .error { color: #ef4444; font-size: 12px; margin-top: 4px; }

        /* Task cards */
        .task-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .task-card {
            background: white;
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            border-left: 4px solid #667eea;
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .task-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .task-card.done { border-left-color: #22c55e; opacity: 0.8; }

        .task-top {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .task-title {
            flex: 1;
            font-size: 15px;
            font-weight: 600;
            color: #2d3748;
        }

        .task-card.done .task-title {
            text-decoration: line-through;
            color: #999;
        }

        /* Time badge */
        .time-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f0f2ff;
            color: #667eea;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            margin-top: 6px;
            margin-bottom: 4px;
        }

        .task-card.done .time-badge {
            background: #f0fdf4;
            color: #22c55e;
        }

        /* Comment */
        .task-comment {
            font-size: 13px;
            color: #888;
            margin-top: 6px;
            padding: 8px 12px;
            background: #f8fafc;
            border-radius: 8px;
            line-height: 1.5;
            border-left: 3px solid #e2e8f0;
        }

        /* Action buttons */
        .task-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .btn-done {
            background: #f0fdf4;
            color: #16a34a;
            border: 1.5px solid #bbf7d0;
            padding: 7px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-done:hover {
            background: #22c55e;
            color: white;
            border-color: #22c55e;
        }

        .task-card.done .btn-done {
            background: #fef9c3;
            color: #ca8a04;
            border-color: #fde68a;
        }

        .btn-delete {
            background: #fff5f5;
            color: #ef4444;
            border: 1.5px solid #fecaca;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: white;
            border-color: #ef4444;
        }

        /* Empty state */
        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #aaa;
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .empty-icon { font-size: 48px; margin-bottom: 12px; }
        .empty p { font-size: 15px; }
    </style>
</head>
<body>
<div class="container">

    {{-- Header --}}
    <div class="header">
        <div class="header-top">
            <h1>Daily Tasks</h1>
            <a href="/tasks/monthly" class="monthly-btn">Monthly View</a>
        </div>

        <form method="GET" action="/tasks">
            <div class="date-nav">
                <a href="/tasks?date={{ $date->copy()->subDay()->toDateString() }}">&#8592;</a>
                <input type="date" name="date" value="{{ $date->toDateString() }}"
                       onchange="this.form.submit()">
                <a href="/tasks?date={{ $date->copy()->addDay()->toDateString() }}">&#8594;</a>
            </div>
        </form>

        @php
            $total     = $tasks->count();
            $completed = $tasks->where('completed', true)->count();
            $pending   = $total - $completed;
            $percent   = $total > 0 ? round(($completed / $total) * 100) : 0;
        @endphp

        <div class="stats">
            <div class="stat">
                <div class="stat-num">{{ $total }}</div>
                <div class="stat-label">Total</div>
            </div>
            <div class="stat">
                <div class="stat-num">{{ $completed }}</div>
                <div class="stat-label">Done</div>
            </div>
            <div class="stat">
                <div class="stat-num">{{ $pending }}</div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat">
                <div class="stat-num">{{ $percent }}%</div>
                <div class="stat-label">Progress</div>
            </div>
        </div>

        <div class="progress-wrap">
            <div class="progress-bar" style="width: {{ $percent }}%"></div>
        </div>
    </div>

    {{-- Add Task Form --}}
    <div class="add-form">
        <h3>Add New Task</h3>
        <form action="/tasks" method="POST">
            @csrf

            {{-- Title --}}
            <div class="form-row-full">
                <div class="form-label">Task title *</div>
                <input type="text" name="title"
                       placeholder="What do you need to do?"
                       value="{{ old('title') }}" autofocus>
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- Date and Time --}}
            <div class="form-row">
                <div style="flex:1">
                    <div class="form-label">Due date *</div>
                    <input type="date" name="due_date"
                           value="{{ old('due_date', $date->toDateString()) }}">
                    @error('due_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div style="flex:1">
                    <div class="form-label">Due time (optional)</div>
                    <input type="time" name="due_time"
                           value="{{ old('due_time') }}">
                </div>
            </div>

            {{-- Comment --}}
            <div class="form-row-full">
                <div class="form-label">Comment (optional)</div>
                <textarea name="comment"
                          placeholder="Add a note or description...">{{ old('comment') }}</textarea>
                @error('comment')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-add">+ Add Task</button>
        </form>
    </div>

    {{-- Task List --}}
    <div class="task-list">
        @forelse ($tasks as $task)
            <div class="task-card {{ $task->completed ? 'done' : '' }}">

                {{-- Top row --}}
                <div class="task-top">
                    <span class="task-title">{{ $task->title }}</span>
                </div>

                {{-- Time badge --}}
                @if($task->due_time)
                    <div class="time-badge">
                        &#9201; {{ \Carbon\Carbon::parse($task->due_time)->format('h:i A') }}
                    </div>
                @endif

                {{-- Comment --}}
                @if($task->comment)
                    <div class="task-comment">{{ $task->comment }}</div>
                @endif

                {{-- Actions --}}
                <div class="task-actions">
                    <form action="/tasks/{{ $task->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn-done">
                            {{ $task->completed ? 'Undo' : 'Mark Done' }}
                        </button>
                    </form>

                    <form action="/tasks/{{ $task->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">Delete</button>
                    </form>
                </div>

            </div>
        @empty
            <div class="empty">
                <div class="empty-icon">📋</div>
                <p>No tasks for this day. Add one above!</p>
            </div>
        @endforelse
    </div>

</div>
</body>
</html>
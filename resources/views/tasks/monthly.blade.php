<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Summary</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .container { max-width: 700px; margin: 0 auto; }

        /* Header */
        .header {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 20px;
            padding: 28px 30px;
            color: white;
            margin-bottom: 24px;
            box-shadow: 0 8px 32px rgba(245,87,108,0.3);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .header h1 { font-size: 24px; font-weight: 700; }

        .back-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .back-btn:hover { background: rgba(255,255,255,0.3); }

        /* Month navigation */
        .month-nav {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .month-nav a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 22px;
        }

        .month-nav a:hover { color: white; }

        .month-nav h2 {
            font-size: 20px;
            font-weight: 600;
            flex: 1;
            text-align: center;
        }

        /* Monthly stats */
        .month-stats {
            display: flex;
            gap: 12px;
            margin-top: 16px;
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

        /* Calendar grid */
        .calendar {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .calendar-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            margin-bottom: 8px;
        }

        .calendar-header span {
            text-align: center;
            font-size: 12px;
            font-weight: 600;
            color: #999;
            padding: 6px 0;
            text-transform: uppercase;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
        }

        .day-cell {
            aspect-ratio: 1;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            border: 2px solid transparent;
            padding: 4px;
        }

        .day-cell:hover { border-color: #f5576c; }

        .day-cell.empty { cursor: default; }
        .day-cell.empty:hover { border-color: transparent; }

        .day-cell.today {
            border-color: #667eea;
            background: #f0f2ff;
        }

        .day-num {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            line-height: 1;
        }

        .day-cell.empty .day-num { color: transparent; }

        /* Task count badge */
        .task-count {
            font-size: 10px;
            font-weight: 700;
            margin-top: 3px;
            padding: 2px 6px;
            border-radius: 20px;
            line-height: 1.4;
        }

        .has-tasks .day-num { color: white; }

        .all-done {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        .all-done .day-num { color: white; }
        .all-done .task-count { background: rgba(255,255,255,0.3); color: white; }

        .some-done {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
        }

        .some-done .day-num { color: white; }
        .some-done .task-count { background: rgba(255,255,255,0.3); color: white; }

        .none-done {
            background: #f8fafc;
        }

        .none-done .task-count { background: #e2e8f0; color: #64748b; }

        /* Legend */
        .legend {
            display: flex;
            gap: 16px;
            margin-top: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #666;
        }

        .legend-dot {
            width: 14px;
            height: 14px;
            border-radius: 4px;
        }

        .dot-green { background: #22c55e; }
        .dot-yellow { background: #fbbf24; }
        .dot-gray { background: #e2e8f0; }
        .dot-blue { border: 2px solid #667eea; background: #f0f2ff; }
    </style>
</head>
<body>
<div class="container">

    {{-- Header --}}
    <div class="header">
        <div class="header-top">
            <h1>Monthly Summary</h1>
            <a href="/tasks" class="back-btn">Daily View</a>
        </div>

        {{-- Month navigation --}}
        @php
            $prevMonth = $current->copy()->subMonth();
            $nextMonth = $current->copy()->addMonth();
            $totalDone = collect($tasksByDay)->flatten()->count();
            $totalAll  = collect($allTasks)->flatten()->count();
            $activeDays = collect($tasksByDay)->count();
        @endphp

        <div class="month-nav">
            <a href="/tasks/monthly?year={{ $prevMonth->year }}&month={{ $prevMonth->month }}">&#8592;</a>
            <h2>{{ $current->format('F Y') }}</h2>
            <a href="/tasks/monthly?year={{ $nextMonth->year }}&month={{ $nextMonth->month }}">&#8594;</a>
        </div>

        <div class="month-stats">
            <div class="stat">
                <div class="stat-num">{{ $totalAll }}</div>
                <div class="stat-label">Total tasks</div>
            </div>
            <div class="stat">
                <div class="stat-num">{{ $totalDone }}</div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat">
                <div class="stat-num">{{ $activeDays }}</div>
                <div class="stat-label">Active days</div>
            </div>
            <div class="stat">
                <div class="stat-num">{{ $totalAll > 0 ? round(($totalDone/$totalAll)*100) : 0 }}%</div>
                <div class="stat-label">Success rate</div>
            </div>
        </div>
    </div>

    {{-- Calendar --}}
    <div class="calendar">
        <div class="calendar-header">
            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)
                <span>{{ $day }}</span>
            @endforeach
        </div>

        <div class="calendar-grid">
            {{-- Empty cells before month starts --}}
            @for ($i = 0; $i < $current->copy()->startOfMonth()->dayOfWeek; $i++)
                <div class="day-cell empty"><span class="day-num">.</span></div>
            @endfor

            {{-- Days of month --}}
            @for ($day = 1; $day <= $current->daysInMonth; $day++)
                @php
                    $done    = isset($tasksByDay[$day]) ? $tasksByDay[$day]->count() : 0;
                    $all     = isset($allTasks[$day])   ? $allTasks[$day]->count()   : 0;
                    $isToday = today()->day == $day
                               && today()->month == $current->month
                               && today()->year  == $current->year;

                    if ($all > 0 && $done == $all) $style = 'all-done';
                    elseif ($done > 0)              $style = 'some-done';
                    elseif ($all > 0)               $style = 'none-done';
                    else                            $style = '';

                    $dateStr = $current->copy()->setDay($day)->toDateString();
                @endphp

                <a href="/tasks?date={{ $dateStr }}"
                   class="day-cell {{ $style }} {{ $isToday ? 'today' : '' }}">
                    <span class="day-num">{{ $day }}</span>
                    @if($all > 0)
                        <span class="task-count">{{ $done }}/{{ $all }}</span>
                    @endif
                </a>
            @endfor
        </div>

        {{-- Legend --}}
        <div class="legend">
            <div class="legend-item">
                <div class="legend-dot dot-green"></div> All done
            </div>
            <div class="legend-item">
                <div class="legend-dot dot-yellow"></div> Partially done
            </div>
            <div class="legend-item">
                <div class="legend-dot dot-gray"></div> No tasks done
            </div>
            <div class="legend-item">
                <div class="legend-dot dot-blue"></div> Today
            </div>
        </div>
    </div>

</div>
</body>
</html>
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'completed',
        'due_date',
        'due_time',
        'comment'
    ];

    // Get tasks for a specific date
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('due_date', $date);
    }

    // Get completed tasks for a specific month
    public function scopeForMonth($query, $year, $month)
    {
        return $query->whereYear('due_date', $year)
                     ->whereMonth('due_date', $month)
                     ->where('completed', true);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskAssign extends Model
{
    protected $fillable = [
        'task_id',
        'assignee_id',
        'assignee_type',
        'assigned_by',
    ];


    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function assignee()
    {
        return $this->morphTo();
    }
}

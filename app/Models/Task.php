<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'title', 'description', 'status', 'due_date', 'assignee_id', 'created_by_id',
    ];
    protected $casts = [
        'due_date' => 'date',
    ];
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }
    public function dependencies()
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'task_id', 'dependency_task_id')
            ->withTimestamps();
    }
    public function dependents()
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'dependency_task_id', 'task_id')
            ->withTimestamps();
    }
}
<?php

/**
 * TASK MODEL
 * 
 * Models in Laravel represent database tables and provide an elegant way
 * to interact with your data using Object-Oriented Programming (OOP).
 * 
 * This is part of the MVC (Model-View-Controller) architecture:
 * - Model: Handles data and business logic (this file)
 * - View: Displays data to users (Blade templates)
 * - Controller: Handles user requests and coordinates Model/View
 * 
 * ELOQUENT ORM:
 * Laravel's Eloquent is an Object-Relational Mapper (ORM) that allows
 * us to work with database records as PHP objects. Each model instance
 * represents a single row in the database table.
 * 
 * Examples:
 * - Task::all() - Get all tasks
 * - Task::find(1) - Find task with ID 1
 * - Task::create([...]) - Create new task
 * - $task->save() - Save changes to database
 * - $task->delete() - Delete the task
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /**
     * HasFactory trait allows us to use factories for testing
     * and seeding the database with sample data.
     */
    use HasFactory;

    /**
     * The table associated with the model.
     * 
     * By convention, Laravel assumes the table name is the plural
     * form of the model name. Task model = tasks table.
     * We can explicitly set it here if needed.
     * 
     * @var string
     */
    protected $table = 'tasks';

    /**
     * Mass Assignment Protection
     * 
     * The $fillable array specifies which attributes can be 
     * mass-assigned (set using Task::create() or $task->fill()).
     * This protects against malicious data injection.
     * 
     * Only these fields can be set via mass assignment:
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'title',        // Task title
        'description',  // Task description
        'status',       // Task status (pending/completed)
        'due_date',     // Task due date
        'priority',     // Task priority (low/medium/high)
        'user_id',      // User who owns this task
    ];

    /**
     * Attribute Casting
     * 
     * The $casts property tells Eloquent to automatically convert
     * certain attributes to specific data types when accessed.
     * 
     * - 'due_date' will be automatically converted to a Carbon date object
     *   This allows us to easily format and manipulate dates.
     * 
     * @var array<string, string>
     */
    protected $casts = [
        'due_date' => 'date',  // Automatically cast to Carbon date instance
    ];

    /**
     * Check if the task is completed
     * 
     * This is an example of encapsulation in OOP.
     * We provide a method to check status instead of
     * directly accessing the property.
     * 
     * @return bool
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if the task is pending
     * 
     * @return bool
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Mark the task as completed
     * 
     * This method updates the task status to 'completed'
     * and saves it to the database.
     * 
     * @return bool
     */
    public function markAsCompleted(): bool
    {
        $this->status = 'completed';
        return $this->save();
    }

    /**
     * Mark the task as pending
     * 
     * This method updates the task status to 'pending'
     * and saves it to the database.
     * 
     * @return bool
     */
    public function markAsPending(): bool
    {
        $this->status = 'pending';
        return $this->save();
    }

    /**
     * Check if the task is overdue
     * 
     * A task is overdue if:
     * 1. It's still pending
     * 2. The due date has passed
     * 
     * @return bool
     */
    public function isOverdue(): bool
    {
        return $this->isPending() && $this->due_date->isPast();
    }

    /**
     * Scope: Get only pending tasks
     * 
     * Query scopes allow us to define common query constraints
     * that we can easily reuse. Usage: Task::pending()->get()
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Get only completed tasks
     * 
     * Usage: Task::completed()->get()
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * RELATIONSHIP: User (Many-to-One / Inverse)
     * 
     * A task belongs to a user.
     * This is an inverse relationship - many tasks can belong to one user.
     * 
     * Usage: $task->user - Get the user who owns this task
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Priority Helper Methods
     * 
     * These methods provide semantic checks for task priority levels.
     * This demonstrates OOP encapsulation - providing clear, reusable methods.
     */

    /**
     * Check if task has high priority
     * 
     * @return bool
     */
    public function isHighPriority(): bool
    {
        return $this->priority === 'high';
    }

    /**
     * Check if task has medium priority
     * 
     * @return bool
     */
    public function isMediumPriority(): bool
    {
        return $this->priority === 'medium';
    }

    /**
     * Check if task has low priority
     * 
     * @return bool
     */
    public function isLowPriority(): bool
    {
        return $this->priority === 'low';
    }

    /**
     * Get priority badge color for UI
     * 
     * Returns Bootstrap color class based on priority
     * Used for displaying priority visually
     * 
     * @return string
     */
    public function getPriorityColor(): string
    {
        return match($this->priority) {
            'high' => 'danger',      // Red for high priority
            'medium' => 'warning',   // Yellow for medium priority
            'low' => 'info',         // Blue for low priority
            default => 'secondary'
        };
    }

    /**
     * Scope: Get only high priority tasks
     * 
     * Usage: Task::highPriority()->get()
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'high');
    }

    /**
     * Scope: Get only medium priority tasks
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeMediumPriority($query)
    {
        return $query->where('priority', 'medium');
    }

    /**
     * Scope: Get only low priority tasks
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLowPriority($query)
    {
        return $query->where('priority', 'low');
    }
}

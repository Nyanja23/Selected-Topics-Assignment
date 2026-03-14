{{--
    INDEX VIEW (index.blade.php) - UPDATED with Search, Filtering, and Priority
    
    FEATURE ENHANCEMENTS IN TEST 2:
    - Added search functionality (search by title or description)
    - Added filtering by status, priority, and date range
    - Added sorting options
    - Added priority badges to task cards
    - Improved dashboard statistics
    
    This demonstrates:
    - Form handling with GET requests
    - Dynamic query building
    - Bootstrap form components
    - Conditional rendering of UI elements
--}}

@extends('tasks.layout')

@section('title', 'All Tasks')

@section('content')
<div class="row">
    <div class="col-12">
        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h2 mb-0">
                    <i class="bi bi-list-task text-primary me-2"></i>
                    All Tasks
                </h1>
                <p class="text-muted mb-0">Manage your tasks efficiently</p>
            </div>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add New Task
            </a>
        </div>

        {{-- FEATURE 1: SEARCH & FILTERING PANEL --}}
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="bi bi-funnel me-2"></i> Search & Filter Tasks
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tasks.index') }}" method="GET" class="row g-3">
                    {{-- Search Input --}}
                    <div class="col-md-4">
                        <label for="search" class="form-label">
                            <i class="bi bi-search me-1"></i> Search Title/Description
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="search" 
                            name="search" 
                            placeholder="Search tasks..."
                            value="{{ $filters['search'] ?? '' }}"
                        >
                    </div>

                    {{-- Status Filter --}}
                    <div class="col-md-3">
                        <label for="status" class="form-label">
                            <i class="bi bi-tag me-1"></i> Status
                        </label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Status</option>
                            <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="completed" {{ ($filters['status'] ?? '') === 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>
                        </select>
                    </div>

                    {{-- Priority Filter --}}
                    <div class="col-md-3">
                        <label for="priority" class="form-label">
                            <i class="bi bi-exclamation-circle me-1"></i> Priority
                        </label>
                        <select class="form-select" id="priority" name="priority">
                            <option value="">All Priorities</option>
                            <option value="high" {{ ($filters['priority'] ?? '') === 'high' ? 'selected' : '' }}>
                                High
                            </option>
                            <option value="medium" {{ ($filters['priority'] ?? '') === 'medium' ? 'selected' : '' }}>
                                Medium
                            </option>
                            <option value="low" {{ ($filters['priority'] ?? '') === 'low' ? 'selected' : '' }}>
                                Low
                            </option>
                        </select>
                    </div>

                    {{-- Sort Option --}}
                    <div class="col-md-2">
                        <label for="sort" class="form-label">
                            <i class="bi bi-sort-down me-1"></i> Sort By
                        </label>
                        <select class="form-select" id="sort" name="sort">
                            <option value="newest" {{ ($filters['sort'] ?? 'newest') === 'newest' ? 'selected' : '' }}>
                                Newest
                            </option>
                            <option value="oldest" {{ ($filters['sort'] ?? '') === 'oldest' ? 'selected' : '' }}>
                                Oldest
                            </option>
                            <option value="due_date" {{ ($filters['sort'] ?? '') === 'due_date' ? 'selected' : '' }}>
                                Due Date
                            </option>
                            <option value="priority" {{ ($filters['sort'] ?? '') === 'priority' ? 'selected' : '' }}>
                                Priority
                            </option>
                        </select>
                    </div>

                    {{-- Filter Buttons --}}
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Apply Filters
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Clear Filters
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Task Statistics Summary --}}
        @if($tasks->count() > 0)
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $tasks->count() }}</h3>
                            <small>Total Tasks</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $tasks->where('status', 'pending')->count() }}</h3>
                            <small>Pending</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $tasks->where('status', 'completed')->count() }}</h3>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $tasks->where('priority', 'high')->count() }}</h3>
                            <small>High Priority</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tasks Grid --}}
            <div class="row">
                @foreach($tasks as $task)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card task-card h-100 {{ $task->isCompleted() ? 'task-completed' : '' }} {{ $task->isOverdue() ? 'task-overdue' : '' }}">
                            {{-- Card Header with Status and Priority --}}
                            <div class="card-header d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    {{-- Status Badge --}}
                                    @if($task->isCompleted())
                                        <span class="badge bg-success me-2">
                                            <i class="bi bi-check-circle me-1"></i> Completed
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark me-2">
                                            <i class="bi bi-hourglass-split me-1"></i> Pending
                                        </span>
                                    @endif

                                    {{-- FEATURE 2: PRIORITY BADGE --}}
                                    <span class="badge bg-{{ $task->getPriorityColor() }}">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </div>
                                
                                {{-- Due Date --}}
                                <small class="text-muted ms-2 text-nowrap">
                                    <i class="bi bi-calendar me-1"></i>
                                    {{ $task->due_date->format('M d') }}
                                </small>
                            </div>
                            
                            <div class="card-body">
                                {{-- Task Title --}}
                                <h5 class="card-title">{{ $task->title }}</h5>
                                
                                {{-- Task Description (truncated) --}}
                                <p class="card-text text-muted">
                                    {{ Str::limit($task->description, 100) }}
                                </p>

                                {{-- Overdue Warning --}}
                                @if($task->isOverdue())
                                    <div class="alert alert-danger py-1 px-2 mb-2">
                                        <small><i class="bi bi-exclamation-triangle me-1"></i> Overdue!</small>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="card-footer bg-transparent">
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                    
                                    <div class="btn-group">
                                        {{-- Toggle Status Button --}}
                                        <form action="{{ route('tasks.toggle-status', $task) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $task->isCompleted() ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $task->isCompleted() ? 'Mark as Pending' : 'Mark as Completed' }}">
                                                <i class="bi {{ $task->isCompleted() ? 'bi-arrow-counterclockwise' : 'bi-check-lg' }}"></i>
                                            </button>
                                        </form>
                                        
                                        {{-- Edit Button --}}
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        
                                        {{-- Delete Button --}}
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty State - No tasks found --}}
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <h3 class="mt-3">
                        @if($filters['search'] || $filters['status'] || $filters['priority'])
                            No tasks match your filters
                        @else
                            No Tasks Yet
                        @endif
                    </h3>
                    <p class="text-muted">
                        @if($filters['search'] || $filters['status'] || $filters['priority'])
                            Try adjusting your filters or create a new task
                        @else
                            Get started by creating your first task!
                        @endif
                    </p>
                    @if($filters['search'] || $filters['status'] || $filters['priority'])
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary mt-2 me-2">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Clear Filters
                        </a>
                    @endif
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-plus-circle me-1"></i> Create a Task
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

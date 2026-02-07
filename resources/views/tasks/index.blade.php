{{--
    INDEX VIEW (index.blade.php)
    
    BLADE TEMPLATE INHERITANCE:
    - @extends('tasks.layout') - This view inherits from layout.blade.php
    - @section('content') - Defines content to fill @yield('content') in parent
    
    This view displays all tasks in a responsive card layout.
    Tasks are passed from TaskController::index() as $tasks variable.
--}}

{{-- Extend the main layout template --}}
@extends('tasks.layout')

{{-- Set the page title --}}
@section('title', 'All Tasks')

{{-- Main content section --}}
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
            {{-- Add New Task Button --}}
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Add New Task
            </a>
        </div>

        {{--
            BLADE CONDITIONAL: @if / @else / @endif
            Check if there are any tasks to display.
            
            count($tasks) returns the number of tasks.
            If 0 (falsy), show "no tasks" message.
        --}}
        @if($tasks->count() > 0)
            {{-- Task Statistics Summary --}}
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $tasks->count() }}</h3>
                            <small>Total Tasks</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning">
                        <div class="card-body text-center">
                            {{--
                                Eloquent Collection Methods:
                                where() filters the collection
                                count() returns the count
                            --}}
                            <h3 class="mb-0">{{ $tasks->where('status', 'pending')->count() }}</h3>
                            <small>Pending</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3 class="mb-0">{{ $tasks->where('status', 'completed')->count() }}</h3>
                            <small>Completed</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tasks Grid --}}
            <div class="row">
                {{--
                    BLADE LOOP: @foreach / @endforeach
                    Loop through each task and display a card.
                    $task is available inside the loop.
                --}}
                @foreach($tasks as $task)
                    <div class="col-md-6 col-lg-4 mb-4">
                        {{--
                            Dynamic CSS Classes:
                            - task-completed class added if task is completed
                            - task-overdue class added if task is overdue
                            
                            We use the model methods: isCompleted() and isOverdue()
                        --}}
                        <div class="card task-card h-100 {{ $task->isCompleted() ? 'task-completed' : '' }} {{ $task->isOverdue() ? 'task-overdue' : '' }}">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                {{--
                                    Status Badge:
                                    Different colors based on status
                                    - pending: warning (yellow)
                                    - completed: success (green)
                                --}}
                                @if($task->isCompleted())
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i> Completed
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-hourglass-split me-1"></i> Pending
                                    </span>
                                @endif

                                {{-- Due Date --}}
                                <small class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>
                                    {{--
                                        Date Formatting:
                                        $task->due_date is a Carbon instance (because of $casts in model)
                                        format('M d, Y') outputs like "Jan 15, 2024"
                                    --}}
                                    {{ $task->due_date->format('M d, Y') }}
                                </small>
                            </div>
                            
                            <div class="card-body">
                                {{-- Task Title --}}
                                <h5 class="card-title">
                                    {{--
                                        Blade Output: {{ }}
                                        Double curly braces automatically escape HTML
                                        to prevent XSS attacks. Use {!! !!} for raw HTML.
                                    --}}
                                    {{ $task->title }}
                                </h5>
                                
                                {{-- Task Description (truncated) --}}
                                <p class="card-text text-muted">
                                    {{--
                                        Str::limit() truncates text to specified length
                                        We limit to 100 characters with '...' suffix
                                    --}}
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
                                    {{-- View Details Link --}}
                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                    
                                    <div class="btn-group">
                                        {{-- Toggle Status Button --}}
                                        <form action="{{ route('tasks.toggle-status', $task) }}" method="POST" class="d-inline">
                                            {{--
                                                CSRF PROTECTION:
                                                @csrf generates a hidden token field.
                                                Laravel verifies this token to prevent
                                                Cross-Site Request Forgery attacks.
                                            --}}
                                            @csrf
                                            {{--
                                                METHOD SPOOFING:
                                                HTML forms only support GET and POST.
                                                @method('PATCH') adds a hidden field
                                                that tells Laravel to treat this as PATCH.
                                            --}}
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
                    <h3 class="mt-3">No Tasks Yet</h3>
                    <p class="text-muted">Get started by creating your first task!</p>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-plus-circle me-1"></i> Create Your First Task
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

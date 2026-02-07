{{--
    SHOW VIEW (show.blade.php)
    
    This view displays the full details of a single task.
    It shows all task information in a clean, readable format.
    
    ROUTE MODEL BINDING:
    The $task variable is automatically populated by Laravel
    based on the {task} parameter in the URL.
    If the task doesn't exist, Laravel returns 404 automatically.
--}}

{{-- Extend the main layout template --}}
@extends('tasks.layout')

{{-- Set the page title dynamically --}}
@section('title', $task->title)

{{-- Main content section --}}
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- Page Header with Breadcrumb --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('tasks.index') }}">Tasks</a>
                    </li>
                    <li class="breadcrumb-item active">{{ Str::limit($task->title, 30) }}</li>
                </ol>
            </nav>
        </div>

        {{-- Main Task Card --}}
        <div class="card shadow-sm {{ $task->isCompleted() ? 'border-success' : '' }} {{ $task->isOverdue() ? 'border-danger' : '' }}">
            {{-- Card Header with Status Badge --}}
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <div>
                    {{--
                        STATUS BADGES:
                        Display different colored badges based on task status.
                        Blade @if/@else directives for conditional rendering.
                    --}}
                    @if($task->isCompleted())
                        <span class="badge bg-success fs-6">
                            <i class="bi bi-check-circle me-1"></i> Completed
                        </span>
                    @else
                        <span class="badge bg-warning text-dark fs-6">
                            <i class="bi bi-hourglass-split me-1"></i> Pending
                        </span>
                    @endif

                    {{-- Overdue Warning --}}
                    @if($task->isOverdue())
                        <span class="badge bg-danger ms-2 fs-6">
                            <i class="bi bi-exclamation-triangle me-1"></i> Overdue
                        </span>
                    @endif
                </div>
                
                {{-- Action Buttons --}}
                <div class="btn-group">
                    {{-- Toggle Status Button --}}
                    <form action="{{ route('tasks.toggle-status', $task) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $task->isCompleted() ? 'btn-warning' : 'btn-success' }}">
                            <i class="bi {{ $task->isCompleted() ? 'bi-arrow-counterclockwise' : 'bi-check-lg' }} me-1"></i>
                            {{ $task->isCompleted() ? 'Mark Pending' : 'Mark Complete' }}
                        </button>
                    </form>
                    
                    {{-- Edit Button --}}
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    
                    {{-- Delete Button --}}
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
            
            {{-- Card Body with Task Details --}}
            <div class="card-body">
                {{-- Task Title --}}
                <h1 class="card-title h2 mb-4 {{ $task->isCompleted() ? 'text-decoration-line-through text-muted' : '' }}">
                    {{--
                        BLADE OUTPUT:
                        {{ $task->title }} automatically escapes HTML
                        to prevent XSS (Cross-Site Scripting) attacks.
                    --}}
                    {{ $task->title }}
                </h1>
                
                {{-- Task Description --}}
                <div class="mb-4">
                    <h5 class="text-muted mb-2">
                        <i class="bi bi-card-text me-2"></i>Description
                    </h5>
                    <div class="p-3 bg-light rounded">
                        {{--
                            nl2br() converts newlines to <br> tags
                            e() escapes HTML (Blade's escape function)
                            {!! !!} outputs raw HTML (needed for <br> tags)
                        --}}
                        {!! nl2br(e($task->description)) !!}
                    </div>
                </div>
            </div>
            
            {{-- Card Footer with Metadata --}}
            <div class="card-footer bg-light">
                <div class="row text-center">
                    {{-- Due Date --}}
                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="bi bi-calendar-event text-primary me-2 fs-4"></i>
                            <div class="text-start">
                                <small class="text-muted d-block">Due Date</small>
                                <strong class="{{ $task->isOverdue() ? 'text-danger' : '' }}">
                                    {{--
                                        CARBON DATE METHODS:
                                        $task->due_date is a Carbon instance
                                        format() - Format to string
                                        diffForHumans() - "2 days ago", "in 3 days"
                                    --}}
                                    {{ $task->due_date->format('F d, Y') }}
                                </strong>
                                <small class="d-block text-muted">
                                    ({{ $task->due_date->diffForHumans() }})
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Created Date --}}
                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="bi bi-clock-history text-info me-2 fs-4"></i>
                            <div class="text-start">
                                <small class="text-muted d-block">Created</small>
                                <strong>{{ $task->created_at->format('M d, Y') }}</strong>
                                <small class="d-block text-muted">
                                    {{ $task->created_at->format('h:i A') }}
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Last Updated --}}
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="bi bi-pencil-square text-secondary me-2 fs-4"></i>
                            <div class="text-start">
                                <small class="text-muted d-block">Last Updated</small>
                                <strong>{{ $task->updated_at->format('M d, Y') }}</strong>
                                <small class="d-block text-muted">
                                    {{ $task->updated_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigation Buttons --}}
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to All Tasks
            </a>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Create New Task
            </a>
        </div>

        {{-- Technical Information Card (Educational) --}}
        <div class="card mt-4 border-info">
            <div class="card-header bg-info text-white">
                <i class="bi bi-mortarboard me-2"></i> MVC Architecture Explanation
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>This page demonstrates the MVC pattern:</strong></p>
                <ul class="mb-0">
                    <li><strong>Model (Task.php):</strong> Stores and retrieves this task data from the database using Eloquent ORM</li>
                    <li><strong>View (show.blade.php):</strong> This Blade template displays the task information</li>
                    <li><strong>Controller (TaskController.php):</strong> The show() method fetched this task and passed it to this view</li>
                </ul>
                <hr>
                <p class="mb-0">
                    <strong>Route Model Binding:</strong> Laravel automatically found this task using the ID in the URL 
                    (<code>/tasks/{{ $task->id }}</code>) and injected it into the controller.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

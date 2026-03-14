{{--
    EDIT VIEW (edit.blade.php)
    
    This view displays the form for editing an existing task.
    The form submits to TaskController::update() via PUT request.
    
    The $task variable is passed from the controller and contains
    the existing task data to pre-fill the form.
    
    KEY DIFFERENCE FROM CREATE:
    - Form uses PUT method (via @method directive)
    - Form fields are pre-filled with existing task data
    - Route includes the task ID: tasks.update($task)
--}}

{{-- Extend the main layout template --}}
@extends('tasks.layout')

{{-- Set the page title --}}
@section('title', 'Edit Task')

{{-- Main content section --}}
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        {{-- Page Header with Breadcrumb Navigation --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('tasks.index') }}">Tasks</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('tasks.show', $task) }}">{{ Str::limit($task->title, 20) }}</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
            <h1 class="h2">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                Edit Task
            </h1>
            <p class="text-muted">Update the task details below.</p>
        </div>

        {{-- Task Edit Form Card --}}
        <div class="card shadow-sm">
            <div class="card-body p-4">
                {{--
                    FORM FOR UPDATING:
                    - action points to update route with task ID
                    - method is POST (HTML limitation)
                    - @method('PUT') tells Laravel to treat as PUT request
                    
                    route('tasks.update', $task) generates: /tasks/{id} (PUT)
                --}}
                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    {{-- CSRF Protection Token --}}
                    @csrf
                    
                    {{--
                        METHOD SPOOFING:
                        HTML forms only support GET and POST methods.
                        To use PUT, PATCH, or DELETE, we use method spoofing.
                        @method('PUT') adds: <input type="hidden" name="_method" value="PUT">
                        Laravel reads this and treats the request as PUT.
                    --}}
                    @method('PUT')

                    {{-- Title Field --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Task Title <span class="text-danger">*</span>
                        </label>
                        {{--
                            PRE-FILLING FORM DATA:
                            old('title', $task->title) returns:
                            1. Old input if validation failed (from previous submission)
                            2. Original task title if no old input exists
                            
                            This provides a good UX - users see their changes if
                            validation failed, or the original data otherwise.
                        --}}
                        <input 
                            type="text" 
                            class="form-control @error('title') is-invalid @enderror" 
                            id="title" 
                            name="title" 
                            value="{{ old('title', $task->title) }}"
                            placeholder="Enter task title"
                            required
                        >
                        @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Description Field --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Description <span class="text-danger">*</span>
                        </label>
                        <textarea 
                            class="form-control @error('description') is-invalid @enderror" 
                            id="description" 
                            name="description" 
                            rows="4"
                            placeholder="Enter task description"
                            required
                        >{{ old('description', $task->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Due Date Field --}}
                    <div class="mb-3">
                        <label for="due_date" class="form-label">
                            Due Date <span class="text-danger">*</span>
                        </label>
                        {{--
                            DATE FORMATTING:
                            $task->due_date is a Carbon instance.
                            format('Y-m-d') outputs the date in the format
                            required by HTML date input (YYYY-MM-DD).
                        --}}
                        <input 
                            type="date" 
                            class="form-control @error('due_date') is-invalid @enderror" 
                            id="due_date" 
                            name="due_date" 
                            value="{{ old('due_date', $task->due_date->format('Y-m-d')) }}"
                            required
                        >
                        @error('due_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">Note: You can set any date when editing (not restricted to future dates).</div>
                    </div>

                    {{-- FEATURE 2: Priority Field (NEW) --}}
                    <div class="mb-3">
                        <label for="priority" class="form-label">
                            Priority Level <span class="text-danger">*</span>
                        </label>
                        {{--
                            SELECT DROPDOWN FOR PRIORITY:
                            Allows editing task priority
                            Uses old() to show previous value if validation failed
                        --}}
                        <select 
                            class="form-select @error('priority') is-invalid @enderror" 
                            id="priority" 
                            name="priority"
                            required
                        >
                            <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>
                                Low Priority
                            </option>
                            <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>
                                Medium Priority
                            </option>
                            <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>
                                High Priority
                            </option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">Update the priority level of this task.</div>
                    </div>

                    {{-- Status Field --}}
                    <div class="mb-4">
                        <label for="status" class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>
                        {{--
                            SELECT DROPDOWN:
                            For the status field, we use a dropdown with two options.
                            The 'selected' attribute is added based on current status.
                        --}}
                        <select 
                            class="form-select @error('status') is-invalid @enderror" 
                            id="status" 
                            name="status"
                            required
                        >
                            {{--
                                CONDITIONAL SELECTED ATTRIBUTE:
                                old('status', $task->status) returns current value
                                We compare it to each option to determine which is selected
                            --}}
                            <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                                🕐 Pending
                            </option>
                            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                                ✅ Completed
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Form Action Buttons --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Update Task
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Danger Zone - Delete Task --}}
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-exclamation-triangle me-2"></i> Danger Zone
            </div>
            <div class="card-body">
                <p class="mb-3">Once you delete a task, it cannot be recovered. Please be certain.</p>
                {{--
                    DELETE FORM:
                    Deleting requires a form with DELETE method.
                    We add JavaScript confirmation before submission.
                --}}
                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Delete This Task
                    </button>
                </form>
            </div>
        </div>

        {{-- Task Info Card --}}
        <div class="card mt-4">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i> Task Information
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li><strong>Task ID:</strong> {{ $task->id }}</li>
                    <li><strong>Created:</strong> {{ $task->created_at->format('M d, Y \a\t h:i A') }}</li>
                    <li><strong>Last Updated:</strong> {{ $task->updated_at->format('M d, Y \a\t h:i A') }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

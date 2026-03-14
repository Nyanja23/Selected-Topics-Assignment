{{--
    CREATE VIEW (create.blade.php)
    
    This view displays the form for creating a new task.
    The form submits to TaskController::store() via POST request.
    
    FORM VALIDATION:
    - Laravel validates data in the controller
    - If validation fails, user is redirected back here
    - Error messages are automatically available via $errors
    - Old input is preserved via old() helper
--}}

{{-- Extend the main layout template --}}
@extends('tasks.layout')

{{-- Set the page title --}}
@section('title', 'Create New Task')

{{-- Main content section --}}
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        {{-- Page Header --}}
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('tasks.index') }}">Tasks</a>
                    </li>
                    <li class="breadcrumb-item active">Create New</li>
                </ol>
            </nav>
            <h1 class="h2">
                <i class="bi bi-plus-circle text-primary me-2"></i>
                Create New Task
            </h1>
            <p class="text-muted">Fill in the details below to create a new task.</p>
        </div>

        {{-- Task Creation Form Card --}}
        <div class="card shadow-sm">
            <div class="card-body p-4">
                {{--
                    FORM ELEMENT:
                    - action: URL to submit to (using route helper)
                    - method: HTTP method (POST for create)
                    
                    route('tasks.store') generates: /tasks (POST)
                --}}
                <form action="{{ route('tasks.store') }}" method="POST">
                    {{--
                        CSRF PROTECTION:
                        @csrf is REQUIRED for all POST/PUT/PATCH/DELETE forms.
                        It generates a hidden token field that Laravel validates
                        to prevent Cross-Site Request Forgery attacks.
                        
                        Without this, Laravel will reject the form submission
                        with a 419 error (Page Expired).
                    --}}
                    @csrf

                    {{-- Title Field --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Task Title <span class="text-danger">*</span>
                        </label>
                        {{--
                            INPUT FIELD WITH VALIDATION STATE:
                            - is-invalid class added if validation error exists
                            - old('title') preserves input after validation failure
                            
                            @error('title') checks if validation error exists for 'title'
                        --}}
                        <input 
                            type="text" 
                            class="form-control @error('title') is-invalid @enderror" 
                            id="title" 
                            name="title" 
                            value="{{ old('title') }}"
                            placeholder="Enter task title"
                            required
                        >
                        {{--
                            VALIDATION ERROR DISPLAY:
                            @error directive creates a block that only shows
                            if validation error exists for the specified field.
                            $message contains the error message.
                        --}}
                        @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">A short, descriptive title for your task.</div>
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
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">Provide details about what needs to be done.</div>
                    </div>

                    {{-- Due Date Field --}}
                    <div class="mb-3">
                        <label for="due_date" class="form-label">
                            Due Date <span class="text-danger">*</span>
                        </label>
                        {{--
                            DATE INPUT:
                            - type="date" shows a date picker
                            - min attribute set to today's date to enforce future dates
                            - Validation also enforces this on the server side
                        --}}
                        <input 
                            type="date" 
                            class="form-control @error('due_date') is-invalid @enderror" 
                            id="due_date" 
                            name="due_date" 
                            value="{{ old('due_date') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >
                        @error('due_date')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">When should this task be completed? Must be today or a future date.</div>
                    </div>

                    {{-- FEATURE 2: Priority Field (NEW) --}}
                    <div class="mb-4">
                        <label for="priority" class="form-label">
                            Priority Level <span class="text-danger">*</span>
                        </label>
                        {{--
                            SELECT DROPDOWN FOR PRIORITY:
                            - Allows user to choose priority when creating task
                            - Default is "medium" priority
                            - Uses HTML select element with three options
                        --}}
                        <select 
                            class="form-select @error('priority') is-invalid @enderror" 
                            id="priority" 
                            name="priority"
                            required
                        >
                            <option value="">Select priority...</option>
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>
                                <i class="bi bi-dash-circle"></i> Low Priority
                            </option>
                            <option value="medium" {{ old('priority') === 'medium' || !old('priority') ? 'selected' : '' }}>
                                <i class="bi bi-exclamation-circle"></i> Medium Priority
                            </option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>
                                <i class="bi bi-exclamation-circle-fill"></i> High Priority
                            </option>
                        </select>
                        @error('priority')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">Assign a priority level to help manage your workload.</div>
                    </div>

                    {{-- Form Action Buttons --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Create Task
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Help Information --}}
        <div class="card mt-4 border-info">
            <div class="card-header bg-info text-white">
                <i class="bi bi-info-circle me-2"></i> Form Validation
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>VALIDATION RULES:</strong></p>
                <ul class="mb-0">
                    <li><strong>Title:</strong> Required field, maximum 255 characters</li>
                    <li><strong>Description:</strong> Required field</li>
                    <li><strong>Due Date:</strong> Required, must be today or a future date</li>
                    <li><strong>Priority:</strong> Required field (Low, Medium, or High)</li>
                </ul>
                <hr>
                <small class="text-muted">
                    <i class="bi bi-shield-check me-1"></i>
                    Laravel validates this data on the server to ensure data integrity and security.
                </small>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-speedometer2 me-2"></i> Task Management Dashboard
                    </h5>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mb-4">
                        <h6>{{ __('Welcome, ' . Auth::user()->name . '!') }}</h6>
                        <p class="text-muted">You are logged in to the Task Management System. Let's get started!</p>
                    </div>

                    {{-- Quick Stats --}}
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-list-task text-info me-2"></i> Manage Tasks
                                    </h6>
                                    <p class="card-text small text-muted">Create, edit, and track your tasks with priority levels and status.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="bi bi-search text-success me-2"></i> Search & Filter
                                    </h6>
                                    <p class="card-text small text-muted">Quickly find tasks using search and advanced filtering options.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <a href="{{ route('tasks.index') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i> Go to Tasks
                        </a>
                        <a href="{{ route('tasks.create') }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-2"></i> Create New Task
                        </a>
                    </div>
                </div>
            </div>

            {{-- Features Showcase --}}
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Features</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i> 
                            <strong>Priority System:</strong> Assign high, medium, or low priority to tasks
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i> 
                            <strong>Status Tracking:</strong> Track task status (pending/completed)
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i> 
                            <strong>Advanced Search:</strong> Search across title and description
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i> 
                            <strong>Filtering Options:</strong> Filter by status, priority, and due dates
                        </li>
                        <li>
                            <i class="bi bi-check-circle text-success me-2"></i> 
                            <strong>Multi-User Support:</strong> Your tasks are private and secure
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<?php

/**
 * TASK CONTROLLER (Resource Controller)
 * 
 * Controllers in Laravel handle HTTP requests and return responses.
 * They act as the middleman between the Model and View in MVC architecture.
 * 
 * MVC ARCHITECTURE:
 * - Model (Task.php): Handles data and business logic
 * - View (Blade templates): Displays data to users
 * - Controller (this file): Receives requests, processes data, returns responses
 * 
 * RESOURCE CONTROLLER:
 * A resource controller provides CRUD operations following RESTful conventions:
 * - index()   : GET    /tasks         - List all tasks
 * - create()  : GET    /tasks/create  - Show form to create task
 * - store()   : POST   /tasks         - Save new task to database
 * - show()    : GET    /tasks/{id}    - Display a single task
 * - edit()    : GET    /tasks/{id}/edit - Show form to edit task
 * - update()  : PUT    /tasks/{id}    - Update task in database
 * - destroy() : DELETE /tasks/{id}    - Delete task from database
 * 
 * Generate with: php artisan make:controller TaskController --resource
 */

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of all tasks.
     * 
     * ROUTING: GET /tasks
     * 
     * FEATURE 1: SEARCH & FILTERING
     * This enhanced index method now supports:
     * - Search by task title or description
     * - Filter by status (pending/completed)
     * - Filter by priority (high/medium/low)
     * - Sort options (newest, oldest, due date, priority)
     * 
     * Query Parameters:
     * - search: Search term to match in title/description
     * - status: Filter by task status
     * - priority: Filter by task priority
     * - sort: Sort order (newest, oldest, due_date, priority)
     * 
     * This demonstrates:
     * - Query building with Eloquent
     * - Dynamic filtering logic
     * - Search functionality
     * - Multiple sort options
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        // Start with base query - get latest tasks first
        // AUTHENTICATION: Filter tasks by current authenticated user
        $query = Task::where('user_id', Auth::id())->latest();

        // SEARCH FEATURE: Search by title or description
        // When user enters search term, find tasks containing it
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                // Use 'like' for partial matching (case-insensitive)
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        // FILTER FEATURE: Filter by status
        // Allow users to see only pending or completed tasks
        if ($request->filled('status')) {
            $status = $request->input('status');
            if (in_array($status, ['pending', 'completed'])) {
                $query->where('status', $status);
            }
        }

        // FILTER FEATURE: Filter by priority
        // Allow filtering by high, medium, or low priority
        if ($request->filled('priority')) {
            $priority = $request->input('priority');
            if (in_array($priority, ['high', 'medium', 'low'])) {
                $query->where('priority', $priority);
            }
        }

        // SORT FEATURE: Dynamic sorting based on user selection
        // Different sort options to organize tasks
        $sort = $request->input('sort', 'newest');
        match($sort) {
            'oldest' => $query->oldest(),  // Oldest first (change from latest)
            'due_date' => $query->orderBy('due_date', 'asc'),  // Sort by due date ascending
            'priority' => $query->orderByRaw("FIELD(priority, 'high', 'medium', 'low')"),  // High to low priority
            default => $query->latest()  // Default: newest first
        };

        // Execute query and retrieve filtered/searched tasks
        $tasks = $query->get();

        // Return the index view with:
        // - tasks: The filtered/searched task collection
        // - filters: Current filter values (for form repopulation)
        return view('tasks.index', [
            'tasks' => $tasks,
            'filters' => [
                'search' => $request->input('search'),
                'status' => $request->input('status'),
                'priority' => $request->input('priority'),
                'sort' => $sort,
            ]
        ]);
    }

    /**
     * Show the form for creating a new task.
     * 
     * ROUTING: GET /tasks/create
     * 
     * This method simply returns the view containing
     * the form for creating a new task.
     * 
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        // Return the create form view
        return view('tasks.create');
    }

    /**
     * Store a newly created task in the database.
     * 
     * ROUTING: POST /tasks
     * 
     * This method handles form submission:
     * 1. Validates the input data
     * 2. Creates a new task record
     * 3. Redirects with success message
     * 
     * FORM VALIDATION:
     * Laravel provides powerful validation. If validation fails,
     * the user is redirected back with error messages.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        /**
         * VALIDATION RULES - UPDATED for Priority
         * 
         * validate() method checks the request data against rules:
         * - required: Field must not be empty
         * - string: Field must be a string
         * - max:255: Maximum 255 characters
         * - date: Must be a valid date
         * - after_or_equal:today: Date must be today or in the future
         * - in:low,medium,high: Priority must be one of these values
         * 
         * If validation fails, Laravel automatically:
         * 1. Redirects back to the previous page
         * 2. Flashes error messages to the session
         * 3. Flashes old input to repopulate the form
         */
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date|after_or_equal:today',
            'priority' => 'required|in:low,medium,high',  // NEW: Priority validation
        ]);

        /**
         * ELOQUENT: Creating a new record with Priority and User Association
         * 
         * Task::create() is a mass assignment method.
         * It creates a new Task instance and saves it to the database.
         * Only fields listed in $fillable (in the model) can be set.
         * 
         * We add 'status' => 'pending' as the default for new tasks.
         * Priority is now included from validated data.
         * AUTHENTICATION: Automatically associate task with current authenticated user
         */
        Task::create([
            'user_id' => Auth::id(),  // NEW: Associate task with authenticated user
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'priority' => $validated['priority'],  // NEW: Set priority from form
            'status' => 'pending', // Default status for new tasks
        ]);

        /**
         * REDIRECT WITH FLASH MESSAGE
         * 
         * After creating the task, we redirect to the index page
         * with a success message stored in the session.
         */
        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    /**
     * Display the specified task.
     * 
     * ROUTING: GET /tasks/{task}
     * 
     * ROUTE MODEL BINDING:
     * Laravel automatically resolves the Task model from the {task}
     * parameter in the URL. If the task doesn't exist, a 404 is thrown.
     * 
     * AUTHORIZATION:
     * Check that the task belongs to the authenticated user.
     * If not, abort with 403 Forbidden response.
     * 
     * @param  \App\Models\Task  $task
     * @return \Illuminate\View\View
     */
    public function show(Task $task): View
    {
        // AUTHENTICATION: Verify task belongs to current user
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this task');
        }

        // Return the show view with the task data
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified task.
     * 
     * ROUTING: GET /tasks/{task}/edit
     * 
     * This method retrieves the task and passes it to the edit form.
     * Route model binding automatically fetches the task.
     * 
     * AUTHORIZATION:
     * Check that the task belongs to the authenticated user.
     * If not, abort with 403 Forbidden response.
     * 
     * @param  \App\Models\Task  $task
     * @return \Illuminate\View\View
     */
    public function edit(Task $task): View
    {
        // AUTHENTICATION: Verify task belongs to current user
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this task');
        }

        // Return the edit form view with the task data
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified task in the database.
     * 
     * ROUTING: PUT/PATCH /tasks/{task}
     * 
     * This method handles the edit form submission:
     * 1. Validates the input data
     * 2. Updates the task record
     * 3. Redirects with success message
     * 
     * AUTHORIZATION:
     * Check that the task belongs to the authenticated user.
     * If not, abort with 403 Forbidden response.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        // AUTHENTICATION: Verify task belongs to current user
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this task');
        }
        /**
         * VALIDATION for update - UPDATED with Priority
         * 
         * Validation rules for updating a task:
         * - priority is now included (can be changed on update)
         * - due_date doesn't require after_or_equal:today (can edit past dates)
         * - status must be pending or completed
         */
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,completed',
            'priority' => 'required|in:low,medium,high',  // NEW: Validate priority
        ]);

        /**
         * ELOQUENT: Updating an existing record with Priority
         * 
         * The update() method updates the task with the validated data.
         * Priority is now included in the update.
         * Only fields in $fillable can be updated via mass assignment.
         */
        $task->update($validated);

        /**
         * Redirect to show page with success message
         */
        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Task updated successfully!');
    }

    /**
     * Remove the specified task from the database.
     * 
     * ROUTING: DELETE /tasks/{task}
     * 
     * This method permanently deletes the task from the database.
     * 
     * AUTHORIZATION:
     * Check that the task belongs to the authenticated user.
     * If not, abort with 403 Forbidden response.
     * 
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Task $task): RedirectResponse
    {
        // AUTHENTICATION: Verify task belongs to current user
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this task');
        }
        /**
         * ELOQUENT: Deleting a record
         * 
         * The delete() method removes the record from the database.
         * This is a permanent deletion (not soft delete).
         */
        $task->delete();

        /**
         * Redirect to index with success message
         */
        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    /**
     * Toggle the status of a task (pending <-> completed)
     * 
     * ROUTING: PATCH /tasks/{task}/toggle-status
     * 
     * This is a custom method (not part of standard resource controller)
     * that allows users to quickly toggle a task's status.
     * 
     * AUTHORIZATION:
     * Check that the task belongs to the authenticated user.
     * If not, abort with 403 Forbidden response.
     * 
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(Task $task): RedirectResponse
    {
        // AUTHENTICATION: Verify task belongs to current user
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this task');
        }

        /**
         * Toggle the status using model methods
         * 
         * We use the model methods we defined:
         * - isCompleted() to check current status
         * - markAsPending() or markAsCompleted() to change status
         */
        if ($task->isCompleted()) {
            $task->markAsPending();
            $message = 'Task marked as pending!';
        } else {
            $task->markAsCompleted();
            $message = 'Task marked as completed!';
        }

        return redirect()
            ->back()
            ->with('success', $message);
    }
}

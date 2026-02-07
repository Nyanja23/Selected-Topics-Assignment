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

class TaskController extends Controller
{
    /**
     * Display a listing of all tasks.
     * 
     * ROUTING: GET /tasks
     * 
     * This method retrieves all tasks from the database
     * and passes them to the index view for display.
     * 
     * ELOQUENT: Task::latest() orders by created_at descending
     * 
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Retrieve all tasks, ordered by most recent first
        // latest() is a shortcut for orderBy('created_at', 'desc')
        $tasks = Task::latest()->get();

        // Return the index view with tasks data
        // compact('tasks') creates ['tasks' => $tasks]
        return view('tasks.index', compact('tasks'));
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
         * VALIDATION RULES
         * 
         * validate() method checks the request data against rules:
         * - required: Field must not be empty
         * - string: Field must be a string
         * - max:255: Maximum 255 characters
         * - date: Must be a valid date
         * - after_or_equal:today: Date must be today or in the future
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
        ]);

        /**
         * ELOQUENT: Creating a new record
         * 
         * Task::create() is a mass assignment method.
         * It creates a new Task instance and saves it to the database.
         * Only fields listed in $fillable (in the model) can be set.
         * 
         * We add 'status' => 'pending' as the default for new tasks.
         */
        Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'status' => 'pending', // Default status for new tasks
        ]);

        /**
         * REDIRECT WITH FLASH MESSAGE
         * 
         * After creating the task, we redirect to the index page
         * with a success message stored in the session.
         * 
         * route('tasks.index') generates the URL for the index route.
         * with('success', '...') flashes a message to the session.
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
     * @param  \App\Models\Task  $task
     * @return \Illuminate\View\View
     */
    public function show(Task $task): View
    {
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
     * @param  \App\Models\Task  $task
     * @return \Illuminate\View\View
     */
    public function edit(Task $task): View
    {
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
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        /**
         * VALIDATION for update
         * 
         * Same validation rules as store().
         * Note: We validate before updating for security.
         */
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,completed',
        ]);

        /**
         * ELOQUENT: Updating an existing record
         * 
         * The update() method updates the task with the validated data.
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
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Task $task): RedirectResponse
    {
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
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(Task $task): RedirectResponse
    {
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

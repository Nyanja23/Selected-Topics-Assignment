<?php

/**
 * WEB ROUTES FILE
 * 
 * ROUTING IN LARAVEL:
 * Routes define the URLs your application responds to.
 * When a user visits a URL, Laravel matches it to a route
 * and executes the associated controller method.
 * 
 * This file defines all web routes for the Task Management System.
 * 
 * ROUTE TYPES:
 * - Route::get()    - Handle GET requests (view pages)
 * - Route::post()   - Handle POST requests (submit forms)
 * - Route::put()    - Handle PUT requests (update resources)
 * - Route::patch()  - Handle PATCH requests (partial update)
 * - Route::delete() - Handle DELETE requests (remove resources)
 * - Route::resource() - Generate all CRUD routes automatically
 */

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TaskController;

/**
 * HOME ROUTE
 * 
 * Redirect the home page based on authentication status.
 * - If authenticated: Redirect to tasks dashboard
 * - If not authenticated: Redirect to login page
 */
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('tasks.index');
    }
    return redirect()->route('login');
});

/**
 * AUTHENTICATED TASK ROUTES
 * 
 * All task routes are protected with 'auth' middleware.
 * Users must be logged in to access task management features.
 * 
 * Route::resource() automatically creates all 7 RESTful routes:
 * 
 * HTTP Method | URI                | Action  | Route Name
 * ------------|--------------------|---------|-----------
 * GET         | /tasks             | index   | tasks.index
 * GET         | /tasks/create      | create  | tasks.create
 * POST        | /tasks             | store   | tasks.store
 * GET         | /tasks/{task}      | show    | tasks.show
 * GET         | /tasks/{task}/edit | edit    | tasks.edit
 * PUT/PATCH   | /tasks/{task}      | update  | tasks.update
 * DELETE      | /tasks/{task}      | destroy | tasks.destroy
 * 
 * The 'auth' middleware ensures only authenticated users can access these routes.
 * Named routes allow us to generate URLs: route('tasks.index')
 */
Route::middleware('auth')->group(function () {
    Route::resource('tasks', TaskController::class);

    /**
     * CUSTOM ROUTE: Toggle Task Status
     * 
     * This is a custom route not part of standard resource routes.
     * It allows users to quickly toggle between pending/completed.
     * 
     * PATCH method is used because we're partially updating the resource.
     * 
     * {task} is a route parameter that uses Route Model Binding.
     * Laravel automatically fetches the Task model with that ID.
     */
    Route::patch('/tasks/{task}/toggle-status', [TaskController::class, 'toggleStatus'])
        ->name('tasks.toggle-status');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

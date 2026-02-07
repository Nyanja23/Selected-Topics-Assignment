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
use App\Http\Controllers\TaskController;

/**
 * HOME ROUTE
 * 
 * Redirect the home page to the tasks index.
 * When users visit /, they'll be redirected to /tasks
 */
Route::get('/', function () {
    return redirect()->route('tasks.index');
});

/**
 * RESOURCE ROUTE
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
 * This single line replaces 7 individual route definitions!
 * Named routes allow us to generate URLs: route('tasks.index')
 */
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

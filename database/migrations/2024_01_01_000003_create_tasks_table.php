<?php

/**
 * MIGRATION FILE
 * 
 * Migrations are like version control for your database.
 * They allow you to define the structure of your database tables
 * using PHP code instead of raw SQL.
 * 
 * This migration creates the 'tasks' table which will store
 * all task information in our Task Management System.
 * 
 * Run this migration with: php artisan migrate
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * The up() method defines what happens when we run the migration.
     * Here we create the 'tasks' table with all required columns.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            // Primary key - auto-incrementing ID
            $table->id();
            
            // Title of the task - required string field
            $table->string('title');
            
            // Description of the task - text field for longer content
            $table->text('description');
            
            // Status field - can only be 'pending' or 'completed'
            // Default value is 'pending' for new tasks
            $table->enum('status', ['pending', 'completed'])->default('pending');
            
            // Due date for the task
            $table->date('due_date');
            
            // Timestamps - automatically adds created_at and updated_at columns
            // Laravel manages these automatically when creating/updating records
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * 
     * The down() method defines what happens when we rollback the migration.
     * Here we simply drop (delete) the 'tasks' table.
     * 
     * Rollback with: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

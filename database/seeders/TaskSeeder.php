<?php

namespace Database\Seeders;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use function Symfony\Component\Clock\now;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            [
                'title' => 'Create Task Manager Project',
                'description' => 'Create a laravel project named Task Manager',
                'status' => 'done',
                'due_date' => Carbon::now()->addDays(7)->toDateString()
            ],[
                'title' => 'Setup Configuration', 
                'description' => 'Setup the .env file, install npm, setup the timezone, setup the database, and renamed the project to Task Manager',
                'status' => 'done',
                'due_date' => Carbon::now()->addDays(7)->toDateString()
            ],[
                'title' => 'Create Task Model and Migration', 
                'description' => 'Create the Task model and migration file and setup the fields according to the requirements',
                'status' => 'done', 
                'due_date' => Carbon::now()->addDays(7)->toDateString()
            ],[
                'title' => 'Create Database Seeder',
                'description' => 'Create a database seeder to populate sample tasks',
                'status' => 'in_progress',
                'due_date' => Carbon::now()->addDays(5)->toDateString()
            ],[
                'title' => 'Build Task Controller',
                'description' => 'Create a controller to handle task operations',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(6)->toDateString()
            ],[
                'title' => 'Create Task Routes',
                'description' => 'Setup routes for task CRUD operations',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(5)->toDateString()
            ],[
                'title' => 'Design Task Views',
                'description' => 'Create Blade templates for task management',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(8)->toDateString()
            ],[
                'title' => 'Add Form Validation',
                'description' => 'Implement validation rules for task creation and updates',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(6)->toDateString()
            ],[
                'title' => 'Setup Task Filtering',
                'description' => 'Add filtering functionality by status and due date',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(7)->toDateString()
            ],[
                'title' => 'Write Unit Tests',
                'description' => 'Create unit tests for all task operations',
                'status' => 'pending',
                'due_date' => Carbon::now()->addDays(10)->toDateString()
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}

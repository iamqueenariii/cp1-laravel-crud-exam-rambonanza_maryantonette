Steps to create the TASK MANAGER laravel project

## Initialization

open cmd

type `cd C:\xampp\htdocs` then press enter

type `laravel new TaskManager` then press enter

type `livewire` then press enter

type `laravel` then press enter

type `no` then press enter

type `1` then press enter

when asked if you want to install npm and run build, type `yes` then press enter

after successful installation, close the cmd.


## Setup github

open **Github Desktop**, click the *File* Ribbon, then click **New Repository**

Enter these details

Name: TaskManager

Description: A system that streamlines the management of tasks.

Local Path: (*Make sure the directory is pointed at `C:\xampp\htdocs`*)

make sure to check the `Initialize this repository with a README`

Git ignore: *select laravel*

License: None


Then click the button **Create repository**

you will see a blue button that says `Publish repository`, click it.

Enter these details

Name: cp1-laravel-crud-exam-<your-name>

*dont make changes for the description and organization but make sure to check the `Keep this code private`*


Then click the `Publish repository`

Once finished, you may close the Github Desktop


## Setting up the initial configuration

open VS code application, then click the *File* ribbon, then click *Open Folder*

navigate to the `C:\xampp\htdocs` and select the **TaskManager** folder then click **Select Folder** button.

open the `.env` file
Change the `APP_NAME` 

open the `config\app.php`, find the `'timezone'` change its value to `'Asia\Manila'`.

open the `resources\views\components\app-logo.blade.php`

change the brand names to `name="{{ config('app.name') }}"`

```
@if($sidebar)
    <flux:sidebar.brand name="{{ config('app.name') }}" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="{{ config('app.name') }}" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
        </x-slot>
    </flux:brand>
@endif
```

then open a terminal in vs code, then type these

`git add .` then enter

`git commit -m "Basic configuration of the project (app_name, timezone)"` then enter

`git push` then enter.


## Creation of Task model and migration

In the vs code terminal, type `php artisan make:model Task -m`. this will create a **Task.php** model in `app\Models\` directory and a **...create_tasks_table.php** migration in the `database\migrations\` directory.

open the `app\Models\Task.php` then add this
```
use SoftDeletes;

protected $fillable = [
    'title', // string, required, max length 150
    'description', // text, optional
    'status', // enum string (pending, in_progress, done; default: pending)
    'due_date', // date
];
```

make sure to add this `use Illuminate\Database\Eloquent\SoftDeletes;` on top of the class

open the migration `database\migrations\***_create_tasks_table.php` and add this
```
Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->string('title', 150);
    $table->text('description')->nullable();
    $table->enum('status', ['pending', 'in_progress', 'done'])->default('pending');
    $table->date('due_date');
    $table->timestamps();
    $table->softDeletes();
});
```

then open a terminal in vs code, then type `php artisan migrate`

if there is no error proceed to type these in the terminal

`git add .` then enter

`git commit -m "Added the Task model and migration"` then enter

`git push` then enter.
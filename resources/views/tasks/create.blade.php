<x-layouts::app :title="__('Create Task')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl bg-blue-50/60 dark:bg-neutral-950/60">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">
                    {{ __('Create Task') }}
                </h1>
                <p class="text-sm text-zinc-600 dark:text-zinc-300">
                    {{ __('Add a new task to the Task Manager.') }}
                </p>
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-6 text-sm shadow-xs dark:border-neutral-700 dark:bg-neutral-900">
            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
                @include('tasks._form', ['submitLabel' => __('Create Task')])
            </form>
        </div>
    </div>
</x-layouts::app>


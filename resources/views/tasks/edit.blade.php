<x-layouts::app :title="__('Edit Task')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl bg-blue-50/60 dark:bg-neutral-950/60">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-semibold text-zinc-800 dark:text-zinc-100">
                    {{ __('Edit Task') }}
                </h1>
                <p class="text-sm text-zinc-600 dark:text-zinc-300">
                    {{ __('Update the details of this task.') }}
                </p>
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-6 text-sm shadow-xs dark:border-neutral-700 dark:bg-neutral-900">
            <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4">
                @method('PUT')
                @include('tasks._form', ['task' => $task, 'submitLabel' => __('Save Changes')])
            </form>
        </div>
    </div>
</x-layouts::app>


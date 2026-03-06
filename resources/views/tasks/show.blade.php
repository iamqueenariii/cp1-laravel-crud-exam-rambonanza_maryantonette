<x-layouts::app :title="$task->title">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl bg-blue-50/60 dark:bg-neutral-950/60">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-semibold text-blue-900 dark:text-blue-100">
                    {{ $task->title }}
                </h1>
                <p class="text-sm text-zinc-600 dark:text-zinc-300">
                    {{ __('Task details') }}
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('tasks.edit', $task) }}"
                    class="inline-flex items-center rounded-md border border-blue-200 px-4 py-2 text-sm font-medium text-blue-700 hover:border-blue-400 hover:text-blue-900 dark:border-blue-900 dark:text-blue-200 dark:hover:border-blue-600 dark:hover:text-blue-100"
                >
                    {{ __('Edit') }}
                </a>
                <form
                    method="POST"
                    action="{{ route('tasks.destroy', $task) }}"
                    onsubmit="return confirm('{{ __('Are you sure you want to delete this task?') }}');"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="inline-flex items-center rounded-md border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:border-red-500 hover:text-red-800 dark:border-red-700 dark:text-red-300 dark:hover:border-red-500 dark:hover:text-red-200"
                    >
                        {{ __('Delete') }}
                    </button>
                </form>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="space-y-3 rounded-xl border border-blue-100 bg-white p-4 text-sm shadow-sm dark:border-blue-900 dark:bg-neutral-950/40">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-100">
                    {{ __('Status') }}
                </h2>
                @php
                    $statusClasses = match ($task->status) {
                        'done' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-900/40 dark:text-blue-200 dark:border-blue-700',
                        'in_progress' => 'bg-sky-100 text-sky-800 border-sky-200 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700',
                        default => 'bg-slate-100 text-slate-800 border-slate-200 dark:bg-slate-800/60 dark:text-slate-100 dark:border-slate-700',
                    };
                @endphp
                <span class="inline-flex rounded-full border px-3 py-1 text-xs font-medium {{ $statusClasses }}">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>
            </div>

            <div class="space-y-3 rounded-xl border border-blue-100 bg-white p-4 text-sm shadow-sm dark:border-blue-900 dark:bg-neutral-950/40">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-100">
                    {{ __('Due date') }}
                </h2>
                <p class="text-sm text-zinc-800 dark:text-zinc-100">
                    {{ optional($task->due_date)->format('Y-m-d') ?? '—' }}
                </p>
            </div>

            <div class="space-y-3 rounded-xl border border-blue-100 bg-white p-4 text-sm shadow-sm dark:border-blue-900 dark:bg-neutral-950/40">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-100">
                    {{ __('Created / Updated') }}
                </h2>
                <p class="text-xs text-zinc-700 dark:text-zinc-200">
                    {{ __('Created at:') }} {{ $task->created_at->format('Y-m-d H:i') }}
                </p>
                <p class="text-xs text-zinc-700 dark:text-zinc-200">
                    {{ __('Updated at:') }} {{ $task->updated_at->format('Y-m-d H:i') }}
                </p>
            </div>
        </div>

        <div class="rounded-xl border border-blue-100 bg-white p-4 text-sm shadow-sm dark:border-blue-900 dark:bg-neutral-950/40">
            <h2 class="mb-2 text-xs font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-100">
                {{ __('Description') }}
            </h2>
            <p class="whitespace-pre-line text-sm text-zinc-800 dark:text-zinc-100">
                {{ $task->description ?: __('No description provided.') }}
            </p>
        </div>

        <div>
            <a
                href="{{ route('tasks.index') }}"
                class="inline-flex items-center rounded-md border border-blue-200 px-4 py-2 text-sm font-medium text-blue-700 hover:border-blue-400 hover:text-blue-900 dark:border-blue-900 dark:text-blue-200 dark:hover:border-blue-600 dark:hover:text-blue-100"
            >
                {{ __('Back to list') }}
            </a>
        </div>
    </div>
</x-layouts::app>


<x-layouts::app :title="__('Tasks')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl bg-blue-50/60 dark:bg-neutral-950/60">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-lg font-semibold text-blue-900 dark:text-blue-100">
                {{ __('Tasks') }}
            </h1>
            <a
                href="{{ route('tasks.create') }}"
                class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-1 dark:bg-blue-500 dark:hover:bg-blue-400"
            >
                {{ __('Create Task') }}
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-md border border-blue-500/40 bg-blue-50 px-4 py-2 text-sm text-blue-700 dark:border-blue-400/60 dark:bg-blue-900/30 dark:text-blue-200">
                {{ session('status') }}
            </div>
        @endif

        <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-end gap-3 rounded-lg border border-blue-100 bg-blue-50/40 p-4 text-sm dark:border-blue-900 dark:bg-blue-950/40">
            <div class="flex flex-1 flex-col min-w-[160px]">
                <label for="q" class="mb-1 text-xs font-medium text-zinc-600 dark:text-zinc-300">
                    {{ __('Search by title') }}
                </label>
                <input
                    type="text"
                    name="q"
                    id="q"
                    value="{{ $filters['q'] ?? '' }}"
                    class="w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-300 dark:border-blue-900 dark:bg-neutral-900 dark:text-white dark:focus:border-blue-400"
                    placeholder="{{ __('Enter keyword...') }}"
                />
            </div>

            <div class="flex flex-col min-w-[140px]">
                <label for="status" class="mb-1 text-xs font-medium text-zinc-600 dark:text-zinc-300">
                    {{ __('Status') }}
                </label>
                <select
                    name="status"
                    id="status"
                    class="rounded-md border border-blue-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-300 dark:border-blue-900 dark:bg-neutral-900 dark:text-white dark:focus:border-blue-400"
                >
                    @php
                        $currentStatus = $filters['status'] ?? '';
                    @endphp
                    <option value="">{{ __('All') }}</option>
                    <option value="pending" @selected($currentStatus === 'pending')>{{ __('Pending') }}</option>
                    <option value="in_progress" @selected($currentStatus === 'in_progress')>{{ __('In Progress') }}</option>
                    <option value="done" @selected($currentStatus === 'done')>{{ __('Done') }}</option>
                </select>
            </div>

            <div class="flex flex-col min-w-[160px]">
                <label for="due_date_sort" class="mb-1 text-xs font-medium text-zinc-600 dark:text-zinc-300">
                    {{ __('Sort by due date') }}
                </label>
                <select
                    name="due_date_sort"
                    id="due_date_sort"
                    class="rounded-md border border-blue-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-300 dark:border-blue-900 dark:bg-neutral-900 dark:text-white dark:focus:border-blue-400"
                >
                    @php
                        $currentSort = $filters['due_date_sort'] ?? 'asc';
                    @endphp
                    <option value="asc" @selected($currentSort === 'asc')>{{ __('Due date (ascending)') }}</option>
                    <option value="desc" @selected($currentSort === 'desc')>{{ __('Due date (descending)') }}</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-1"
                >
                    {{ __('Apply') }}
                </button>
                <a
                    href="{{ route('tasks.index') }}"
                    class="inline-flex items-center rounded-md border border-blue-200 px-4 py-2 text-sm font-medium text-blue-700 hover:border-blue-400 hover:text-blue-900 dark:border-blue-900 dark:text-blue-200 dark:hover:border-blue-600 dark:hover:text-blue-100"
                >
                    {{ __('Reset') }}
                </a>
            </div>
        </form>

        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-blue-100 bg-white text-sm shadow-sm dark:border-blue-900 dark:bg-neutral-950/40">
            <div class="relative w-full overflow-x-auto">
                <table class="min-w-full border-collapse text-left">
                    <thead class="border-b border-blue-100 bg-blue-50 text-xs uppercase tracking-wide text-blue-700 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-100">
                        <tr>
                            <th class="px-4 py-3">{{ __('Title') }}</th>
                            <th class="px-4 py-3">{{ __('Status') }}</th>
                            <th class="px-4 py-3">{{ __('Due date') }}</th>
                            <th class="px-4 py-3 hidden md:table-cell">{{ __('Description') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            <tr class="border-b border-blue-50 text-sm text-zinc-800 last:border-b-0 hover:bg-blue-50/60 dark:border-blue-900/60 dark:text-zinc-100 dark:hover:bg-blue-950/40">
                                <td class="px-4 py-3 align-top">
                                    <a
                                        href="{{ route('tasks.show', $task) }}"
                                        class="font-medium text-zinc-900 underline-offset-2 hover:underline dark:text-white"
                                    >
                                        {{ $task->title }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @php
                                        $statusClasses = match ($task->status) {
                                            'done' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-900/40 dark:text-blue-200 dark:border-blue-700',
                                            'in_progress' => 'bg-sky-100 text-sky-800 border-sky-200 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700',
                                            default => 'bg-slate-100 text-slate-800 border-slate-200 dark:bg-slate-800/60 dark:text-slate-100 dark:border-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-full border px-2 py-0.5 text-xs font-medium {{ $statusClasses }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    {{ optional($task->due_date)->format('Y-m-d') ?? '—' }}
                                </td>
                                <td class="px-4 py-3 align-top hidden md:table-cell max-w-xs">
                                    <p class="line-clamp-2 text-xs text-zinc-600 dark:text-zinc-300">
                                        {{ $task->description ?: __('No description') }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 align-top text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a
                                            href="{{ route('tasks.edit', $task) }}"
                                            class="rounded-md border border-blue-200 px-3 py-1 text-xs font-medium text-blue-700 hover:border-blue-400 hover:text-blue-900 dark:border-blue-900 dark:text-blue-200 dark:hover:border-blue-600 dark:hover:text-blue-100"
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
                                                class="rounded-md border border-red-300 px-3 py-1 text-xs font-medium text-red-700 hover:border-red-500 hover:text-red-800 dark:border-red-700 dark:text-red-300 dark:hover:border-red-500 dark:hover:text-red-200"
                                            >
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                    {{ __('No tasks found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-neutral-200 bg-white px-4 py-3 text-xs text-zinc-600 dark:border-neutral-800 dark:bg-neutral-900 dark:text-zinc-300">
                {{ $tasks->links() }}
            </div>
        </div>
    </div>
</x-layouts::app>


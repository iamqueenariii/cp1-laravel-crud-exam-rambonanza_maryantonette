@props([
    'task' => null,
])

@php
    $statuses = [
        'pending' => __('Pending'),
        'in_progress' => __('In Progress'),
        'done' => __('Done'),
    ];
@endphp

@csrf

<div class="space-y-4">
    <div>
        <label for="title" class="mb-1 block text-sm font-medium text-blue-900 dark:text-blue-100">
            {{ __('Title') }}
            <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            name="title"
            id="title"
            value="{{ old('title', $task?->title) }}"
            maxlength="150"
            required
            class="block w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-xs outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:focus:border-white"
        />
        @error('title')
            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-blue-900 dark:text-blue-100">
            {{ __('Description') }}
        </label>
        <textarea
            name="description"
            id="description"
            rows="4"
            class="block w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-xs outline-none focus:border-black dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:focus:border-white"
        >{{ old('description', $task?->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label for="status" class="mb-1 block text-sm font-medium text-blue-900 dark:text-blue-100">
                {{ __('Status') }}
                <span class="text-red-500">*</span>
            </label>
            <select
                name="status"
                id="status"
                required
                class="block w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-300 dark:border-blue-900 dark:bg-neutral-900 dark:text-white dark:focus:border-blue-400"
            >
                @foreach ($statuses as $value => $label)
                    <option
                        value="{{ $value }}"
                        @selected(old('status', $task?->status ?? 'pending') === $value)
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="due_date" class="mb-1 block text-sm font-medium text-blue-900 dark:text-blue-100">
                {{ __('Due date') }}
                <span class="text-xs font-normal text-zinc-500 dark:text-zinc-400">
                    ({{ __('optional') }})
                </span>
            </label>
            <input
                type="date"
                name="due_date"
                id="due_date"
                value="{{ old('due_date', optional($task?->due_date)->format('Y-m-d')) }}"
                class="block w-full rounded-md border border-blue-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-xs outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-300 dark:border-blue-900 dark:bg-neutral-900 dark:text-white dark:focus:border-blue-400"
            />
            @error('due_date')
                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="mt-6 flex items-center justify-between gap-3">
    <a
        href="{{ route('tasks.index') }}"
        class="inline-flex items-center rounded-md border border-blue-200 px-4 py-2 text-sm font-medium text-blue-700 hover:border-blue-400 hover:text-blue-900 dark:border-blue-900 dark:text-blue-200 dark:hover:border-blue-600 dark:hover:text-blue-100"
    >
        {{ __('Back to list') }}
    </a>

    <button
        type="submit"
        class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-1"
    >
        {{ $attributes->get('submitLabel', __('Save')) }}
    </button>
</div>


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Task Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-xl font-bold mb-4">
                    {{ $task->title }}
                </h3>

                <div class="mb-4">
                    <strong>Task Date:</strong>
                    {{ $task->task_date->format('F d, Y') }}
                </div>

                <div class="mb-4">
                    <strong>Status:</strong>

                    <span class="{{ $task->status === 'done' ? 'text-green-600' : 'text-orange-600' }}">
                        {{ ucfirst($task->status) }}
                    </span>
                </div>

                <div class="mb-6">
                    <strong>Created:</strong>
                    {{ $task->created_at->format('F d, Y h:i A') }}
                </div>

                @auth
                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="bg-green-600 text-white px-4 py-2 rounded">
                        Edit Task
                    </a>
                @endauth

                <a href="{{ route('tasks.index') }}"
                   class="ml-2 text-gray-600">
                    Back to Task List
                </a>

            </div>
        </div>
    </div>
</x-app-layout>

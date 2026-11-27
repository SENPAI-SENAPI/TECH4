
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Task
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Task Title -->
                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Task Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $task->title) }}"
                            placeholder="Enter task title"
                            class="w-full border border-gray-300 rounded-md p-2"
                            required
                            maxlength="150"
                        >

                        @error('title')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Task Date -->
                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Task Date
                        </label>

                        <input
                            type="date"
                            name="task_date"
                            value="{{ old('task_date', $task->task_date->format('Y-m-d')) }}"
                            class="w-full border border-gray-300 rounded-md p-2"
                            required
                        >

                        @error('task_date')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            Status
                        </label>

                        <select
                            name="status"
                            class="w-full border border-gray-300 rounded-md p-2"
                            required
                        >
                            <option value="pending"
                                {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="done"
                                {{ old('status', $task->status) === 'done' ? 'selected' : '' }}>
                                Done
                            </option>
                        </select>

                        @error('status')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-3 mt-6">

                        <button
                            type="submit"
                            style="background-color: #2563eb !important; color: #ffffff !important; border: none; padding: 10px 22px; border-radius: 6px; font-weight: 600; cursor: pointer;"
                        >
                            Update Task
                        </button>

                        <a
                            href="{{ route('tasks.index') }}"
                            style="color: #4b5563; text-decoration: none;"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>

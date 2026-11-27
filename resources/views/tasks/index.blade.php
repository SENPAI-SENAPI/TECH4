
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tasks for Today Management System
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        Task List
                    </h3>

                    @auth
                        <a href="{{ route('tasks.create') }}"
                           style="background-color: #2563eb; color: white;"
                           class="inline-block px-5 py-2 rounded-md font-semibold hover:opacity-90">
                            + Create New Task
                        </a>
                    @endauth
                </div>

                @if($tasks->isEmpty())
                    <p class="text-gray-500">No tasks available.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border p-3 text-left">Task</th>
                                    <th class="border p-3">Date</th>
                                    <th class="border p-3">Status</th>
                                    <th class="border p-3">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($tasks as $task)
                                    <tr>
                                        <td class="border p-3">
                                            {{ $task->title }}
                                        </td>

                                        <td class="border p-3 text-center">
                                            {{ $task->task_date->format('M d, Y') }}
                                        </td>

                                        <td class="border p-3 text-center">
                                            <span class="{{ $task->status === 'done' ? 'text-green-600' : 'text-orange-600' }}">
                                                {{ ucfirst($task->status) }}
                                            </span>
                                        </td>

                                        <td class="border p-3 text-center">
                                            <a href="{{ route('tasks.show', $task->id) }}"
                                               class="text-blue-600">
                                                View
                                            </a>

                                            @auth
                                                <span class="mx-1">|</span>

                                                <a href="{{ route('tasks.edit', $task->id) }}"
                                                   class="text-green-600">
                                                    Edit
                                                </a>

                                                <span class="mx-1">|</span>

                                                <form action="{{ route('tasks.destroy', $task->id) }}"
                                                      method="POST"
                                                      class="inline"
                                                      onsubmit="return confirm('Archive this task?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-600">
                                                        Archive
                                                    </button>
                                                </form>
                                            @endauth
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

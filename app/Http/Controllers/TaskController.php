<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Mail\TaskCompletedMail;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    // Display all active tasks
    public function index()
    {
        $tasks = Task::where('is_archived', false)
            ->orderBy('task_date', 'desc')
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    // Display create form
    public function create()
    {
        return view('tasks.create');
    }

    // Save new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'task_date' => 'required|date',
            'status' => 'required|in:pending,done',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    // Display individual task
    public function show(Task $task)
    {
        abort_if($task->is_archived, 404);

        return view('tasks.show', compact('task'));
    }

    // Display edit form
    public function edit(Task $task)
    {
        abort_if($task->is_archived, 404);

        return view('tasks.edit', compact('task'));
    }

    // Update existing task and send completion email
    public function update(Request $request, Task $task)
    {
        abort_if($task->is_archived, 404);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'task_date' => 'required|date',
            'status' => 'required|in:pending,done',
        ]);

        $previousStatus = $task->status;

        $task->update($validated);

        // Send email only when status changes to done
        if (
            $previousStatus !== 'done' &&
            $task->status === 'done'
        ) {
            $recipient = config('mail.task_notification_recipient');

            if ($recipient) {
                Mail::to($recipient)->send(
                    new TaskCompletedMail($task)
                );
            }
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    // Archive task instead of permanently deleting it
    public function destroy(Task $task)
    {
        $task->update([
            'is_archived' => true,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task archived successfully!');
    }
}

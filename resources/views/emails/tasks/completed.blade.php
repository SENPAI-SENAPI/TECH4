<x-mail::message>
# Task Completed!

Good day!

This is an automatic notification that the following task has been marked as completed.

**Task Title:** {{ $task->title }}

**Task Date:** {{ $task->task_date->format('F d, Y') }}

**Status:** {{ ucfirst($task->status) }}

<x-mail::button :url="url('/tasks/' . $task->id)">
View Completed Task
</x-mail::button>

Thank you!

Regards,

Tasks for Today Management System
</x-mail::message>

@extends('layout.app')  {{-- Adjust if your layout is named differently --}}

@section('content')
<div class="container mt-4">
    <h2>Trash Bin</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($tasks->count())
        <table class="table table-bordered table-hover mt-3">
            <thead class="table-light">
                <tr>
                    <th>Task</th>
                    <th>Deleted At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->deleted_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('tasks.restore', $task->id) }}" class="btn btn-success btn-sm">Restore</a>

                        <a href="{{ route('tasks.forceDelete', $task->id) }}"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to permanently delete this task?')">
                           Delete Permanently
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No deleted tasks found.</p>
    @endif
</div>
@endsection

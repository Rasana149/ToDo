<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">My To-Do List</h2>

    <!-- Add Task Form -->
    <form method="POST" action="/tasks" class="mb-4 d-flex">
        @csrf
        <input type="text" name="title" class="form-control me-2" placeholder="Enter new task" required>
        <button type="submit" class="btn btn-primary">Add</button>
    </form>

    <!-- Tasks List -->
    <ul class="list-group">
        @foreach ($tasks as $task)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <!-- Complete / Undo Button -->
                <form action="/tasks/{{ $task->id }}" method="POST" class="m-0 me-3">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm {{ $task->is_completed ? 'btn-success' : 'btn-outline-secondary' }}">
                        {{ $task->is_completed ? 'Undo' : 'Complete' }}
                    </button>
                </form>

                <!-- Task Title -->
                <span class="flex-grow-1" style="{{ $task->is_completed ? 'text-decoration: line-through; color: gray;' : '' }}">
                    {{ $task->title }}
                </span>

                <!-- Delete Button -->
                <form action="/tasks/{{ $task->id }}" method="POST" class="m-0 ms-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>

<!-- Bootstrap JS Bundle (optional, for interactive components) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

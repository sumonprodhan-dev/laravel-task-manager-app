<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Optional: Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h1 class="h3 fw-bold text-center mb-4 text-primary">
                        <i class="bi bi-check2-square me-2"></i>Task Manager
                    </h1>

                    <!-- Add Task Form -->
                    <form action="{{ route('tasks.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="title" class="form-control form-control-lg" 
                                   placeholder="Enter a new task..." required autofocus>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-plus-lg"></i> Add
                            </button>
                        </div>
                    </form>

                    <!-- Success Alert -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Task List -->
                    @if($tasks->isEmpty())
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-inbox display-1 text-secondary opacity-25"></i>
                            <p class="mt-3">No tasks yet. Add one above!</p>
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($tasks as $task)
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <span class="fs-5">{{ $task->title }}</span>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST"
                                          onsubmit="return confirm('Delete this task permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="text-center mt-4 text-muted small">
                Simple Task Manager • develop by <a href="https://www.linkedin.com/in/sumonprodhan-dev/" target="_blank">Sumon Prodhan</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS (for alerts & modals) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
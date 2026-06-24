<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A modern, responsive todo list application to manage your tasks efficiently.">
    <title>@yield('title', 'Todo List') | Todo App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --bg-light: #f0f2f5;
            --card-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            --card-shadow-hover: 0 4px 20px rgba(0, 0, 0, 0.12);
            --transition-base: all 0.2s ease;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #1a1a2e;
        }

        .navbar {
            background: var(--primary-gradient) !important;
            box-shadow: 0 2px 16px rgba(102, 126, 234, 0.3);
            padding: 0.85rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.35rem;
            letter-spacing: -0.02em;
        }

        .main-content {
            flex: 1;
            padding-bottom: 2rem;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: var(--transition-base);
        }

        .card:hover {
            box-shadow: var(--card-shadow-hover);
        }

        .badge-priority-high {
            background-color: #fee2e2;
            color: #dc2626;
            font-weight: 600;
            padding: 0.35em 0.75em;
            border-radius: 50px;
            font-size: 0.78rem;
        }

        .badge-priority-medium {
            background-color: #fff7ed;
            color: #ea580c;
            font-weight: 600;
            padding: 0.35em 0.75em;
            border-radius: 50px;
            font-size: 0.78rem;
        }

        .badge-priority-normal {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
            padding: 0.35em 0.75em;
            border-radius: 50px;
            font-size: 0.78rem;
        }

        .badge-status-completed {
            background-color: #dcfce7;
            color: #16a34a;
            font-weight: 600;
            padding: 0.35em 0.75em;
            border-radius: 50px;
            font-size: 0.78rem;
        }

        .badge-status-pending {
            background-color: #f1f5f9;
            color: #64748b;
            font-weight: 600;
            padding: 0.35em 0.75em;
            border-radius: 50px;
            font-size: 0.78rem;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            transition: var(--transition-base);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-primary {
            color: #667eea;
            border-color: #667eea;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-outline-primary:hover {
            background: var(--primary-gradient);
            border-color: transparent;
        }

        .btn-outline-secondary {
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-outline-danger {
            border-radius: 8px;
            font-weight: 500;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #e2e8f0;
            padding: 0.6rem 0.9rem;
            transition: var(--transition-base);
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }

        .table > :not(caption) > * > * {
            padding: 0.9rem 1rem;
        }

        .table thead th {
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            border-bottom: 2px solid #e2e8f0;
        }

        .alert-success {
            background-color: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
            border-radius: 10px;
        }

        .page-header {
            margin-bottom: 1.75rem;
        }

        .page-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        footer {
            padding: 1.5rem 0;
            text-align: center;
            color: #94a3b8;
            font-size: 0.85rem;
        }
    </style>
    @yield('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('todos.index') }}">✅ TaskFlow</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('students*') ? 'active' : '' }}" href="{{ route('students.index') }}">Students</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-content">
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✓ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @yield('content')
    </div>

    <footer>
        <div class="container">
            <p class="mb-0">TaskFlow &mdash; Stay organized, stay productive.</p>
        </div>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
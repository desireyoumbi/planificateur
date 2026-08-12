<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Authentification')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --deepseek-blue: #0d1b2a;
            --deepseek-blue-light: #1b2d45;
            --lime-green: #a8e600;
            --lime-green-dark: #7fb800;
            --dark-orange: #e85d04;
            --text-light: #e8edf2;
            --text-muted: #8a9bb5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--deepseek-blue);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .auth-container {
            background: var(--deepseek-blue-light);
            border-radius: 20px;
            padding: 40px;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(168, 230, 0, 0.1);
            animation: fadeInUp 0.6s ease-out;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header .icon {
            font-size: 3rem;
            color: var(--lime-green);
            margin-bottom: 10px;
        }

        .auth-header h1 {
            color: var(--text-light);
            font-size: 1.8rem;
            font-weight: 700;
        }

        .auth-header h1 span {
            color: var(--lime-green);
        }

        .auth-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .form-control {
            background: rgba(13, 27, 42, 0.6);
            border: 2px solid rgba(168, 230, 0, 0.15);
            color: var(--text-light);
            border-radius: 12px;
            padding: 12px 18px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(13, 27, 42, 0.8);
            border-color: var(--lime-green);
            color: var(--text-light);
            box-shadow: 0 0 0 4px rgba(168, 230, 0, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .form-label {
            color: var(--text-light);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-label .required {
            color: var(--dark-orange);
        }

        .btn-auth {
            background: var(--lime-green);
            color: var(--deepseek-blue);
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(168, 230, 0, 0.3);
            width: 100%;
            cursor: pointer;
        }

        .btn-auth:hover {
            background: var(--lime-green-dark);
            color: var(--deepseek-blue);
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(168, 230, 0, 0.4);
        }

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            color: var(--text-muted);
        }

        .auth-footer a {
            color: var(--lime-green);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .alert-success {
            background: rgba(168, 230, 0, 0.15);
            border: 1px solid var(--lime-green);
            color: var(--lime-green);
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 20px;
        }

        .alert-danger {
            background: rgba(232, 93, 4, 0.15);
            border: 1px solid var(--dark-orange);
            color: var(--dark-orange);
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 20px;
        }

        .invalid-feedback {
            color: var(--dark-orange);
            font-size: 0.85rem;
            margin-top: 5px;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-check-input {
            background-color: rgba(13, 27, 42, 0.6);
            border: 2px solid rgba(168, 230, 0, 0.3);
        }

        .form-check-input:checked {
            background-color: var(--lime-green);
            border-color: var(--lime-green);
        }

        .form-check-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="icon"><i class="fas fa-tasks"></i></div>
            <h1>ToDo <span>Manager</span></h1>
            <p>@yield('subtitle', 'Gérez vos tâches et réunions')</p>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-danger">
                <ul class="mb-0" style="list-style: none; padding: 0;">
                    @foreach($errors->all() as $error)
                        <li><i class="fas fa-exclamation-circle me-1"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

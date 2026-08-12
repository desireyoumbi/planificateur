<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des tâches</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 40px;
            color: #0d1b2a;
        }
        h1 {
            color: #0d1b2a;
            border-bottom: 3px solid #a8e600;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .header-info {
            margin-bottom: 20px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #0d1b2a;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .priority-high { color: #e85d04; font-weight: bold; }
        .priority-medium { color: #f4a261; font-weight: bold; }
        .priority-low { color: #a8e600; font-weight: bold; }
        .completed { text-decoration: line-through; color: #999; }
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-high { background: #e85d04; color: white; }
        .badge-medium { background: #f4a261; color: white; }
        .badge-low { background: #a8e600; color: white; }
        .badge-completed { background: #2d3748; color: white; }
        .badge-pending { background: #a8e600; color: white; }
        .category-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
            background: #e8edf2;
            color: #0d1b2a;
        }
    </style>
</head>
<body>
    <h1>📋 Liste des tâches</h1>
    
    <div class="header-info">
        <p><strong>Généré le :</strong> {{ now()->format('d/m/Y H:i') }}</p>
        <p><strong>Total :</strong> {{ count($tasks) }} tâche(s)</p>
        <p><strong>Utilisateur :</strong> {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Priorité</th>
                <th>Catégorie</th>
                <th>Échéance</th>
                <th>Statut</th>
                <th>Créé le</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="{{ $task->is_completed ? 'completed' : '' }}">
                        {{ $task->title }}
                        @if($task->description)
                            <br><small style="color: #666;">{{ \Illuminate\Support\Str::limit($task->description, 50) }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $task->priority }}">
                            {{ $task->priority_label }}
                        </span>
                    </td>
                    <td>{{ $task->category->name ?? '—' }}</td>
                    <td>{{ $task->due_date ? $task->due_date->format('d/m/Y') : '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $task->is_completed ? 'completed' : 'pending' }}">
                            {{ $task->is_completed ? '✅ Terminée' : '🔄 En cours' }}
                        </span>
                    </td>
                    <td>{{ $task->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>📌 ToDo Manager - Toutes les tâches sont listées ci-dessus</p>
        <p style="font-size: 10px;">Généré par {{ auth()->user()->name }} le {{ now()->format('d/m/Y') }}</p>
    </div>
</body>
</html>

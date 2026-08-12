<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des tâches</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #333;
        }
        h1 {
            font-size: 18px;
            color: #1f2937;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 8px;
            margin-bottom: 4px;
        }
        .subtitle {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #4f46e5;
            color: white;
            text-align: left;
            padding: 6px 8px;
            font-size: 10px;
        }
        td {
            padding: 6px 8px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .priority {
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            color: white;
        }
        .priority-Importante { background-color: #ef4444; }
        .priority-Moyenne { background-color: #f59e0b; }
        .priority-Basse { background-color: #10b981; }
        .completed {
            text-decoration: line-through;
            color: #9ca3af;
        }
        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Liste de mes tâches</h1>
    <div class="subtitle">Généré le {{ now()->format('d/m/Y à H:i') }} — {{ $contacts->count() }} tâche(s)</div>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Priorité</th>
                <th>Catégorie</th>
                <th>Échéance</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $task)
                <tr>
                    <td class="{{ $task->is_completed ? 'completed' : '' }}">{{ $task->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($task->description, 60) }}</td>
                    <td>
                        <span class="priority priority-{{ $task->priority }}">{{ $task->priority }}</span>
                    </td>
                    <td>{{ $task->category->name ?? '—' }}</td>
                    <td>{{ $task->due_date ? $task->due_date->format('d/m/Y') : '—' }}</td>
                    <td>{{ $task->is_completed ? 'Terminée' : 'En cours' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding: 20px;">Aucune tâche à afficher</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Planificateur — export généré automatiquement</div>
</body>
</html>
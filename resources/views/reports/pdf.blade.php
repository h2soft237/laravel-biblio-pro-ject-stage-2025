<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <table>
        @if ($reportType === 'borrowed')
            <thead>
                <tr>
                    <th>Titre du livre</th>
                    <th>Emprunté par</th>
                    <th>Date d'emprunt</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $borrowing)
                    <tr>
                        <td>{{ $borrowing->book->title ?? 'N/A' }}</td>
                        <td>{{ $borrowing->user->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Aucun emprunt trouvé.</td></tr>
                @endforelse
            </tbody>
        @elseif ($reportType === 'popular')
            <thead>
                <tr>
                    <th>Titre du livre</th>
                    <th>Nombre d'emprunts</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr>
                        <td>{{ $item->book->title ?? 'N/A' }}</td>
                        <td>{{ $item->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">Aucun livre populaire trouvé.</td></tr>
                @endforelse
            </tbody>
        @elseif ($reportType === 'overdue')
            <thead>
                <tr>
                    <th>Titre du livre</th>
                    <th>Emprunté par</th>
                    <th>Date d'emprunt</th>
                    <th>Jours de retard</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $borrowing)
                    <tr>
                        <td>{{ $borrowing->book->title ?? 'N/A' }}</td>
                        <td>{{ $borrowing->user->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($borrowing->borrowed_at)->diffInDays(now()) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Aucun livre en retard trouvé.</td></tr>
                @endforelse
            </tbody>
        @endif
    </table>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rappel de livre en retard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #eeeeee;
        }
        .header h1 {
            color: #333333;
            font-size: 24px;
        }
        .content {
            padding-top: 20px;
            color: #555555;
            line-height: 1.6;
        }
        .book-list {
            list-style: none;
            padding: 0;
        }
        .book-item {
            background-color: #f9f9f9;
            border: 1px solid #eeeeee;
            border-left: 5px solid #ff4d4f;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #aaaaaa;
        }
        .button {
            display: inline-block;
            background-color: #3b82f6;
            color: #ffffff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Rappel de livre en retard</h1>
        </div>
        <div class="content">
            <p>Bonjour {{ $user->name }},</p>
            <p>Il semblerait que vous ayez des livres en retard à la bibliothèque. Veuillez les retourner dès que possible pour éviter des pénalités.</p>
            <p>Voici la liste des livres concernés :</p>
            <ul class="book-list">
                @foreach ($borrowings as $borrowing)
                    <li class="book-item">
                        <strong>{{ $borrowing->book->title }}</strong> - Emprunté le {{ $borrowing->borrowed_at->format('d/m/Y') }}
                    </li>
                @endforeach
            </ul>
            <p>Merci pour votre attention.</p>
            <p>Cordialement,<br>L'équipe de la bibliothèque</p>
        </div>
        <div class="footer">
            <p>Ceci est un e-mail automatique, merci de ne pas y répondre.</p>
        </div>
    </div>
</body>
</html>

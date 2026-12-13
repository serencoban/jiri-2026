<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invitation à une épreuve Jiri</title>
</head>
<body>
    <h1>Vous êtes invité à une épreuve !</h1>
    <p>Bonjour {{ $evaluator->firstname }} {{ $evaluator->lastname }},</p>
    <p>Vous avez été invité en tant qu'évaluateur à l'épreuve {{ $jiri->name }}.</p>
    <p>Vous pourrez consulter les travaux des étudiants et encoder vos évaluations directement depuis Jiri.</p>
    <p>
        <a href="{{ route('evaluation.evaluated.index', ['token' => $token]) }}" title="Accéder à votre espace d'évaluation">Accéder à l'épreuve</a>
    </p>
    <p>Ce lien est personnel. Merci de ne pas le partager.</p>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin — {{ $bulletin->student->user->name ?? 'Étudiant' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a2744; padding: 24px; }
        h1 { font-size: 18px; border-bottom: 2px solid #1a2744; padding-bottom: 8px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 8px 12px; text-align: left; border: 1px solid #dde3f0; }
        th { background: #f0f2f7; font-weight: 600; }
        .label { color: #6b7a99; width: 40%; }
        .footer { margin-top: 32px; font-size: 10px; color: #6b7a99; }
    </style>
</head>
<body>
    <h1>BULLETIN DE NOTES</h1>
    <table>
        <tr><td class="label">Étudiant</td><td><strong>{{ $bulletin->student->user->name ?? '—' }}</strong></td></tr>
        <tr><td class="label">N° étudiant</td><td>{{ $bulletin->student->numero_etudiant ?? '—' }}</td></tr>
        <tr><td class="label">Niveau</td><td>{{ $bulletin->niveau }}</td></tr>
        <tr><td class="label">Semestre</td><td>{{ $bulletin->semestre }} — {{ $bulletin->annee_universitaire }}</td></tr>
        <tr><td class="label">Moyenne</td><td><strong>{{ $bulletin->moyenne ?? '—' }}/20</strong></td></tr>
        <tr><td class="label">Date d'édition</td><td>{{ $bulletin->generated_at ? $bulletin->generated_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</td></tr>
    </table>
    <div class="footer">Document généré par UniPortal — Bulletin officiel</div>
</body>
</html>

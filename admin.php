<?php
require_once __DIR__ . '/includes/database.php';
$database = new ContactDatabase(__DIR__ . '/data/contacts.db');
$messages = $database->fetchMessages();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - AIEG Textile Pro</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        body { background-color: #0b1a2d; color: #fff; }
        main { max-width: 1100px; margin: 40px auto; padding: 24px; background: rgba(8, 17, 33, 0.85); border-radius: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.1); text-align: left; }
        th { text-transform: uppercase; letter-spacing: .08em; font-size: 0.85rem; }
        tbody tr:hover { background-color: rgba(255,255,255,0.05); }
        .empty-state { text-align: center; padding: 48px 0; font-size: 1.2rem; opacity: 0.75; }
        .badge { padding: 4px 12px; border-radius: 999px; font-size: 0.85rem; font-weight: 600; }
        .badge.mines { background: #f97316; color: #0b1a2d; }
        .badge.hotels { background: #22d3ee; color: #0b1a2d; }
        .badge.universites { background: #a78bfa; color: #0b1a2d; }
        header { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        header a { color: #22d3ee; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <main>
        <header>
            <div>
                <p class="eyebrow">Espace confidentiel</p>
                <h1>Messages reçus</h1>
            </div>
            <a href="./">&larr; Retour au site</a>
        </header>

        <?php if (empty($messages)): ?>
            <p class="empty-state">Aucun message pour le moment. Les demandes clients apparaîtront ici dès leur soumission.</p>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Entreprise</th>
                            <th>Secteur prioritaire</th>
                            <th>Message</th>
                            <th>Reçu le</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td><?= htmlspecialchars($message['full_name']) ?></td>
                                <td><?= htmlspecialchars($message['company']) ?></td>
                                <td>
                                    <?php
                                        $label = htmlspecialchars(ucfirst($message['sector']));
                                        $class = match ($message['sector']) {
                                            'mines' => 'badge mines',
                                            'hotellerie' => 'badge hotels',
                                            'universites' => 'badge universites',
                                            default => 'badge'
                                        };
                                    ?>
                                    <span class="<?= $class ?>"><?= $label ?></span>
                                </td>
                                <td><?= nl2br(htmlspecialchars($message['message'])) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($message['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>

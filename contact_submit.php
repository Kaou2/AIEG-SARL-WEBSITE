<?php
require_once __DIR__ . '/includes/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$payload = [
    'full_name' => trim($_POST['full_name'] ?? ''),
    'company'   => trim($_POST['company'] ?? ''),
    'sector'    => trim($_POST['sector'] ?? ''),
    'message'   => trim($_POST['message'] ?? ''),
];

$errors = [];
if ($payload['full_name'] === '') {
    $errors[] = 'Le nom complet est obligatoire.';
}
if ($payload['company'] === '') {
    $errors[] = "Le nom de l'entreprise est obligatoire.";
}
if ($payload['sector'] === '') {
    $errors[] = 'Veuillez indiquer un secteur prioritaire.';
}
if ($payload['message'] === '') {
    $errors[] = 'Merci de détailler votre besoin.';
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

try {
    $database = new ContactDatabase(__DIR__ . '/data/contacts.db');
    $database->storeMessage($payload);
    echo json_encode(['success' => true, 'message' => 'Votre demande a bien été envoyée.']);
} catch (Throwable $exception) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "Une erreur est survenue. Veuillez réessayer plus tard.",
    ]);
}

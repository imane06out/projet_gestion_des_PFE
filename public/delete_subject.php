
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('encadrant');

$id = (int)($_POST['id'] ?? 0);
$userId = (int)$_SESSION['user']['id'];

// Supprimer uniquement son propre sujet disponible
$stmt = $pdo->prepare(
    "DELETE FROM sujets_pfe
     WHERE id = :id
     AND encadrant_id = :user
     AND statut = 'disponible'"
);

$stmt->execute([
    'id' => $id,
    'user' => $userId
]);

redirect('index.php');

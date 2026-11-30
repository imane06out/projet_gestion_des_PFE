
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Seul un étudiant connecté peut réserver
requireRole('etudiant');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$sujetId = (int)($_POST['sujet_id'] ?? 0);
$userId = (int)$_SESSION['user']['id'];

try {
    $pdo->beginTransaction();

    // Verrouiller le sujet pendant la réservation
    $stmt = $pdo->prepare(
        "SELECT id FROM sujets_pfe
         WHERE id = :id AND statut = 'disponible'
         FOR UPDATE"
    );
    $stmt->execute(['id' => $sujetId]);

    if (!$stmt->fetch()) {
        throw new Exception('Sujet non disponible.');
    }

    // Vérifier que l'étudiant n'a pas déjà un sujet
    $stmt = $pdo->prepare(
        'SELECT id FROM sujets_pfe WHERE etudiant_id = :id'
    );
    $stmt->execute(['id' => $userId]);

    if ($stmt->fetch()) {
        throw new Exception('Vous avez déjà un sujet.');
    }

    // Réserver le sujet
    $stmt = $pdo->prepare(
        "UPDATE sujets_pfe
         SET etudiant_id = :user, statut = 'reserve'
         WHERE id = :sujet"
    );
    $stmt->execute([
        'user' => $userId,
        'sujet' => $sujetId
    ]);

    $pdo->commit();
    redirect('my_subject.php');

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    exit('Réservation impossible : ' . e($e->getMessage()));
}

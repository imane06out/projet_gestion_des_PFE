
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Seul un etudiant connecte peut reserver
requireRole('etudiant');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$sujetId = (int)($_POST['sujet_id'] ?? 0);
$userId = (int)$_SESSION['user']['id'];

try {
    $pdo->beginTransaction();

    // Verrouiller le sujet pendant la reservation
    $stmt = $pdo->prepare(
        "SELECT id FROM sujets_pfe
         WHERE id = :id AND statut = 'disponible'
         FOR UPDATE"
    );
    $stmt->execute(['id' => $sujetId]);

    if (!$stmt->fetch()) {
        throw new Exception('Sujet non disponible.');
    }

    // Verifier que l'etudiant n'a pas deja son sujet
    $stmt = $pdo->prepare(
        'SELECT id FROM sujets_pfe WHERE etudiant_id = :id'
    );
    $stmt->execute(['id' => $userId]);

    if ($stmt->fetch()) {
        throw new Exception('Vous avez deja un sujet.');
    }

    // Reserver le sujet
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

    exit('Reservation impossible : ' . e($e->getMessage()));
}

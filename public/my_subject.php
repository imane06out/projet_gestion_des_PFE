
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('etudiant');

// Récupérer le sujet de l'étudiant connecté
$stmt = $pdo->prepare(
    'SELECT * FROM sujets_pfe WHERE etudiant_id = :id'
);
$stmt->execute(['id' => $_SESSION['user']['id']]);
$sujet = $stmt->fetch();

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Mon sujet PFE</h2>

<?php if ($sujet): ?>
    <h3><?= e($sujet['titre']) ?></h3>
    <p><?= e($sujet['description']) ?></p>
    <p>Technologies : <?= e($sujet['technologies']) ?></p>
    <p>Statut : <?= e($sujet['statut']) ?></p>
<?php else: ?>
    <p>Vous n'avez pas encore réservé de sujet.</p>
<?php endif; ?>

</main>
</body>
</html>


<?php
require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('etudiant');

// Recuperer le sujet de l'etudiant connectee
$stmt = $pdo->prepare(
    'SELECT * FROM sujets_pfe WHERE etudiant_id = :id'
);
$stmt->execute(['id' => $_SESSION['user']['id']]);
$sujet = $stmt->fetch();

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Mon sujet PFE</h2>

<?php if ($sujet): ?>
    <section class="my-subject">
        <span class="status-badge status-<?= e($sujet['statut']) ?> mb-2">
            <?= $sujet['statut'] === 'reserve' ? 'Réservé' : 'Disponible' ?>
        </span>
        <h3><?= e($sujet['titre']) ?></h3>
        <p class="text-secondary"><?= e($sujet['description']) ?></p>
        <div class="tech-tags">
            <?php foreach (array_filter(array_map('trim', explode(',', (string)$sujet['technologies']))) as $tech): ?>
                <span class="tech-tag"><?= e($tech) ?></span>
            <?php endforeach; ?>
        </div>
    </section>
<?php else: ?>
    <div class="empty-state">
        <span class="icon">📭</span>
        <p class="mb-3">Vous n'avez pas encore réservé de sujet.</p>
        <a href="index.php" class="btn btn-brand">Parcourir le catalogue</a>
    </div>
<?php endif; ?>

</main>
</body>
</html>

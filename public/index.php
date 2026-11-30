
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Récupérer les filtres
$keyword = trim($_GET['keyword'] ?? '');
$status = $_GET['status'] ?? '';

// Préparer la requête
$sql = 'SELECT sujets_pfe.*, users.nom AS encadrant
        FROM sujets_pfe
        JOIN users ON sujets_pfe.encadrant_id = users.id
        WHERE 1=1';

$params = [];

// Filtrer par mot-clé
if ($keyword !== '') {
    $sql .= ' AND (titre LIKE :keyword1 OR technologies LIKE :keyword2)';
    $params['keyword1'] = '%' . $keyword . '%';
    $params['keyword2'] = '%' . $keyword . '%';
}

// Filtrer par statut
if (in_array($status, ['disponible', 'reserve'], true)) {
    $sql .= ' AND statut = :status';
    $params['status'] = $status;
}

// Exécuter la requête
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sujets = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h2><?= tr('Catalogue des sujets PFE', 'PFE Subjects Catalogue') ?></h2>

<!-- Formulaire de recherche et de filtrage -->
<form method="get">
    <input type="text" name="keyword" placeholder="<?= tr('mot-cle', 'keyword')?>"
           value="<?= e($keyword) ?>">

    <select name="status">
        <option value=""><?= tr('Tous les statuts', 'All statuses') ?></option>
        <option value="disponible" <?= $status === 'disponible' ? 'selected' : '' ?>>
            <?= tr('Disponible', 'Available') ?>
        </option>
        <option value="reserve" <?= $status === 'reserve' ? 'selected' : '' ?>>
            <?= tr('Réservé', 'Reserved') ?>
        </option>
    </select>

    <button type="submit"><?= tr('Rechercher', 'Search') ?></button>
</form>

<!-- Afficher les sujets -->
<?php foreach ($sujets as $sujet): ?>
    <article>
        <h3><?= e($sujet['titre']) ?></h3>
        <p><?= e($sujet['description']) ?></p>
        <p>Technologies : <?= e($sujet['technologies']) ?></p>
        <p><?= tr('Encadrant', 'Supervisor') ?> : <?= e($sujet['encadrant']) ?></p>
        <p><?= tr('Statut', 'Status') ?> : <?= e($sujet['statut']) ?></p>

        <!-- Réservation pour les étudiants -->
        <?php if (
            !empty($_SESSION['user']) &&
            $_SESSION['user']['role'] === 'etudiant' &&
            $sujet['statut'] === 'disponible'
        ): ?>
            <form method="post" action="reserve.php">
                <input type="hidden" name="sujet_id"
                       value="<?= (int)$sujet['id'] ?>">
                <button type="submit"><?= tr('Réserver', 'Reserve') ?></button>
            </form>
        <?php endif; ?>

        <!-- Modification et suppression pour l'encadrant propriétaire -->
        <?php if (
            !empty($_SESSION['user']) &&
            $_SESSION['user']['role'] === 'encadrant' &&
            (int)$sujet['encadrant_id'] === (int)$_SESSION['user']['id'] &&
            $sujet['statut'] === 'disponible'
        ): ?>
            <a href="edit_subject.php?id=<?= (int)$sujet['id'] ?>">
                <?= tr('Modifier', 'Edit') ?>
            </a>

            <form method="post" action="delete_subject.php">
                <input type="hidden" name="id"
                       value="<?= (int)$sujet['id'] ?>">
                <button type="submit"><?= tr('Supprimer', 'Delete') ?></button>
            </form>
        <?php endif; ?>

    </article>
<?php endforeach; ?>

</main>
</body>
</html>

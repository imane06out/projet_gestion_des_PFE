
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// pour recuperer les filtres
$keyword = trim($_GET['keyword'] ?? '');
$status = $_GET['status'] ?? '';

// Preparer la requete
$sql = 'SELECT sujets_pfe.*, users.nom AS encadrant
        FROM sujets_pfe
        JOIN users ON sujets_pfe.encadrant_id = users.id
        WHERE 1=1';

$params = [];

// Filtrer par mot cle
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

// Executer la requet
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sujets = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h2><?= tr('Catalogue des sujets PFE', 'PFE Subjects Catalogue') ?></h2>

<!-- Formulaire de recherche et de filtrage -->
<form method="get" class="filter-bar row g-2 align-items-center">
    <div class="col-12 col-md">
        <input class="form-control" type="text" name="keyword" placeholder="🔍 <?= tr('mot-cle', 'keyword')?>"
               value="<?= e($keyword) ?>">
    </div>

    <div class="col-12 col-md-3">
    <select class="form-select" name="status">
        <option value=""><?= tr('Tous les statuts', 'All statuses') ?></option>
        <option value="disponible" <?= $status === 'disponible' ? 'selected' : '' ?>>
            <?= tr('Disponible', 'Available') ?>
        </option>
        <option value="reserve" <?= $status === 'reserve' ? 'selected' : '' ?>>
            <?= tr('Reserve', 'Reserved') ?>
        </option>
    </select>
    </div>

    <div class="col-12 col-md-auto">
        <button type="submit" class="btn btn-brand w-100"><?= tr('Rechercher', 'Search') ?></button>
    </div>
</form>

<!-- Afficher les sujets -->
<?php if (!$sujets): ?>
    <div class="empty-state">
        <span class="icon">🗂️</span>
        <?= tr('Aucun sujet ne correspond à votre recherche.', 'No subject matches your search.') ?>
    </div>
<?php endif; ?>

<div class="subjects-grid">
<?php foreach ($sujets as $sujet): ?>
    <article class="subject-card <?= $sujet['statut'] === 'reserve' ? 'is-reserved' : '' ?>">
        <div>
            <span class="status-badge status-<?= e($sujet['statut']) ?>">
                <?= $sujet['statut'] === 'reserve' ? tr('Réservé', 'Reserved') : tr('Disponible', 'Available') ?>
            </span>
        </div>
        <h3><?= e($sujet['titre']) ?></h3>
        <p class="desc"><?= e($sujet['description']) ?></p>

        <div class="tech-tags">
            <?php foreach (array_filter(array_map('trim', explode(',', (string)$sujet['technologies']))) as $tech): ?>
                <span class="tech-tag"><?= e($tech) ?></span>
            <?php endforeach; ?>
        </div>

        <div class="meta">
            <span><?= tr('Encadrant', 'Supervisor') ?> : <strong><?= e($sujet['encadrant']) ?></strong></span>
        </div>

        <div class="card-actions">

        <!-- Reservation pour les etudiants -->
        <?php if (
            !empty($_SESSION['user']) &&
            $_SESSION['user']['role'] === 'etudiant' &&
            $sujet['statut'] === 'disponible'
        ): ?>
            <form method="post" action="reserve.php">
                <input type="hidden" name="sujet_id"
                       value="<?= (int)$sujet['id'] ?>">
                <button type="submit" class="btn btn-brand btn-sm"><?= tr('Reserver', 'Reserve') ?></button>
            </form>
        <?php endif; ?>

        <!-- Modification et suppression pour l'encadrant proprietaire -->
        <?php if (
            !empty($_SESSION['user']) &&
            $_SESSION['user']['role'] === 'encadrant' &&
            (int)$sujet['encadrant_id'] === (int)$_SESSION['user']['id'] &&
            $sujet['statut'] === 'disponible'
        ): ?>
            <a class="btn btn-outline-primary btn-sm" href="edit_subject.php?id=<?= (int)$sujet['id'] ?>">
                <?= tr('Modifier', 'Edit') ?>
            </a>

            <form method="post" action="delete_subject.php">
                <input type="hidden" name="id"
                       value="<?= (int)$sujet['id'] ?>">
                <button type="submit" class="btn btn-outline-danger btn-sm"
                        onclick="return confirm('<?= tr('Supprimer ce sujet ?', 'Delete this subject?') ?>')"><?= tr('Supprimer', 'Delete') ?></button>
            </form>
        <?php endif; ?>
        </div>

    </article>
<?php endforeach; ?>
</div>

</main>
</body>
</html>

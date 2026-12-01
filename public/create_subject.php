
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('encadrant');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $technologies = trim($_POST['technologies'] ?? '');

    if ($titre !== '' && $description !== '' && $technologies !== '') {
        $stmt = $pdo->prepare(
            'INSERT INTO sujets_pfe
             (titre, description, technologies, encadrant_id)
             VALUES (:titre, :description, :technologies, :id)'
        );

        $stmt->execute([
            'titre' => $titre,
            'description' => $description,
            'technologies' => $technologies,
            'id' => $_SESSION['user']['id']
        ]);

        redirect('index.php');
    }

    $error = 'Tous les champs sont obligatoires.';
}

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Publier un sujet PFE</h2>

<?php if (isset($error)): ?>
    <p class="alert-custom"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" class="form-card">
    <div class="mb-3">
        <label class="form-label" for="titre">Titre</label>
        <input class="form-control" type="text" id="titre" name="titre" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" required></textarea>
    </div>

    <div class="mb-4">
        <label class="form-label" for="technologies">Technologies</label>
        <input class="form-control" type="text" id="technologies" name="technologies"
               placeholder="PHP, MySQL, Bootstrap…" required>
    </div>

    <button type="submit" class="btn btn-brand px-4">Publier</button>
    <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
</form>

</main>
</body>
</html>

<?php
$theme = currentTheme();
$lang = currentLanguage();
?>
<!doctype html>
<html lang="<?= e($lang) ?>" data-bs-theme="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des PFE — LSI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<header>
    <a href="index.php">Gestion des PFE</a>

    <nav>
        <?php if (!empty($_SESSION['user'])): ?>

            <a href="index.php">
                <?= tr('Catalogue', 'Catalogue') ?>
            </a>

            <?php if ($_SESSION['user']['role'] === 'etudiant'): ?>
                <a href="my_subject.php">
                    <?= tr('Mon sujet', 'My subject') ?>
                </a>
            <?php endif; ?>

            <?php if ($_SESSION['user']['role'] === 'encadrant'): ?>
                <a href="create_subject.php">
                    <?= tr('Publier un sujet', 'Publish a subject') ?>
                </a>
            <?php endif; ?>

            <span>
                <?= e($_SESSION['user']['nom']) ?>
                (<?= e($_SESSION['user']['role']) ?>)
            </span>

            <a href="logout.php">
                <?= tr('Déconnexion', 'Logout') ?>
            </a>

        <?php endif; ?>

        <form action="preferences.php" method="post">

            <label>
                <?= tr('Thème', 'Theme') ?>
                <select name="theme">
                    <option value="light" <?= $theme === 'light' ? 'selected' : '' ?>><?= tr('Clair', 'Light')?></option>
                    <option value="dark" <?= $theme === 'dark' ? 'selected' : '' ?>><?= tr('Sombre', 'Dark')?></option>
                </select>
            </label>

            <label>
                <?= tr('Langue', 'Language') ?>
                <select name="lang">
                    <option value="fr" <?= $lang === 'fr' ? 'selected' : '' ?>>FR</option>
                    <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>EN</option>
                </select>
            </label>

            <button type="submit">
                <?= tr('Appliquer', 'Apply') ?>
            </button>

        </form>
    </nav>
</header>

<main class="container py-4">
    
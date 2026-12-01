<?php
$theme = currentTheme();
$lang = currentLanguage();
$initial = !empty($_SESSION['user']) ? mb_strtoupper(mb_substr((string)$_SESSION['user']['nom'], 0, 1)) : '';
?>
<!doctype html>
<html lang="<?= e($lang) ?>" data-bs-theme="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des PFE — LSI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>

<header class="site-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span class="brand-logo">🎓</span> Gestion des PFE
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto align-items-lg-center gap-lg-1">
                    <?php if (!empty($_SESSION['user'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php"><?= tr('Catalogue', 'Catalogue') ?></a>
                        </li>

                        <?php if ($_SESSION['user']['role'] === 'etudiant'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="my_subject.php"><?= tr('Mon sujet', 'My subject') ?></a>
                            </li>
                        <?php endif; ?>

                        <?php if ($_SESSION['user']['role'] === 'encadrant'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="create_subject.php"><?= tr('Publier un sujet', 'Publish a subject') ?></a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 gap-lg-3">
                    <form class="prefs-form" action="preferences.php" method="post">
                        <label>
                            <?= tr('Theme', 'Theme') ?>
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

                        <button type="submit"><?= tr('Appliquer', 'Apply') ?></button>
                    </form>

                    <?php if (!empty($_SESSION['user'])): ?>
                        <span class="user-chip">
                            <span class="avatar"><?= e($initial) ?></span>
                            <span>
                                <?= e($_SESSION['user']['nom']) ?>
                                <small>(<?= e($_SESSION['user']['role']) ?>)</small>
                            </span>
                        </span>
                        <a class="nav-link" href="logout.php">⏻ <?= tr('Deconnexion', 'Logout') ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="container py-4">

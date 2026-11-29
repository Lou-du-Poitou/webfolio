<?php
require_once __DIR__ . '/../configs/constants.php';
require_once __DIR__ . '/../configs/contents.php';
require_once __DIR__ . '/../configs/metadata.php';

require_once __DIR__ . '/../elements/icons.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(SELF_TITLE) ?></title>

    <!-- Icônes -->
    <link rel="icon" 
        type="image/png" 
        href="assets/icons/icon.png"
    >

    <link rel="shortcut icon" 
        type="image/x-icon" 
        href="assets/icons/icon.ico"
    >

    <!-- Meta -->
    <meta name="description" content="<?= htmlspecialchars(META_DESCRIPTION) ?>">
    <meta name="author" content="<?= htmlspecialchars(META_AUTHOR) ?>">
    <meta name="theme-color" content="<?= htmlspecialchars(META_THEME_COLOR) ?>">
    <meta name="keywords" content="<?= htmlspecialchars(META_KEYWORDS) ?>">
    <meta name="robots" content="<?= htmlspecialchars(META_ROBOTS) ?>">

    <!-- SEO (OG:) -->
    <meta property="og:image" content="<?= htmlspecialchars(META_OG_IMAGE) ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars(META_OG_SITE_NAME) ?>">
    <meta property="og:title" content="<?= htmlspecialchars(META_OG_TITLE) ?>">
    <meta property="og:description" content="<?= htmlspecialchars(META_OG_DESCRIPTION) ?>">
    <meta property="og:type" content="<?= htmlspecialchars(META_OG_TYPE) ?>">
    <meta property="og:keywords" content="<?= htmlspecialchars(META_OG_KEYWORDS) ?>">
    <meta property="og:url" content="<?= htmlspecialchars(META_OG_URL) ?>">

    <!-- Styles -->
    <link rel="stylesheet" 
        href="assets/styles/styles.css"
    >

    <!-- FontAwesome (Icones) -->
    <link rel="stylesheet" 
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
    >

    <!-- Scripts -->
    <script src="assets/scripts/app.js"
        type="module"
    ></script>
</head>
<body>
    <!-- Progress bar (see app.js) -->
    <div id="progress" aria-hidden="true" data-item="progress"></div>

    <!-- Header -->
    <header class="header">
        <div class="header-inner">
            <div class="header-left">
                <a href="#">
                    <span
                        class="header-title"
                        aria-label="<?= htmlspecialchars(SELF_AUTHOR) ?>"
                        role="figure"
                    ><?= htmlspecialchars(SELF_INITIALS) ?></span>
                </a>
                <nav 
                    class="header-nav"
                    id="header-nav"
                    aria-label="Navigation principale"
                >
                    <?php foreach (NAVIGATION as $href => $label): ?>
                    <a 
                        href="<?= htmlspecialchars($href) ?>"
                    ><?= htmlspecialchars($label) ?></a>
                    <?php endforeach; ?>
                </nav>
            </div>

            <div class="header-right">
                <button
                    type="button"
                    class="header-action"
                    aria-label="Imprimer la page"
                    onclick="window.print()"
                >
                    <?= iconElement('solid', 'print') ?>
                </button>

                <!-- Toggle theme (see app.js) -->
                <button
                    type="button"
                    class="header-action"
                    id="toggle-theme"
                    aria-label="Changer de thème"
                >
                    <?= iconElement('solid', 'circle-half-stroke') ?>
                </button>

                <!-- Toggle menu (see app.js) -->
                <button
                    type="button"
                    class="header-action"
                    id="toggle-menu"
                    aria-label="Ouvrir le menu"
                    tabindex="-1"
                >
                    <?= iconElement('solid', 'bars') ?>
                </button>
            </div>
        </div>
    </header>
    <main class="main">
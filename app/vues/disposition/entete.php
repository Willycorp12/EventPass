<?php
// ============================================================
// EVENTPASS v2 — En-tête global
// Fichier : app/vues/disposition/entete.php
// ============================================================
$pageActuelle = $_GET['url'] ?? 'accueil';
$estConnecte  = isset($_SESSION['utilisateur']);
$role         = $_SESSION['utilisateur']['role'] ?? 'visiteur';
$langue       = $_SESSION['langue'] ?? 'fr';
?>
<!DOCTYPE html>
<html lang="<?= $langue ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass — <?= htmlspecialchars($titrePage ?? 'Plateforme de gestion des billets') ?></title>

    <!-- Bootstrap local -->
    <link rel="stylesheet" href="<?= URL_BASE ?>/public/bootstrap/css/bootstrap.min.css">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- CSS global de l'application -->
    <link rel="stylesheet" href="<?= URL_BASE ?>/public/css/style.css">

    <script>
        var urlBase = '<?= URL_BASE ?>';
        // Appliquer le mode nuit immédiatement pour éviter le flash
        if (localStorage.getItem('ep_mode_nuit') === '1') {
            document.documentElement.classList.add('mode-nuit');
        }
    </script>
</head>

<body>

    <!-- Barre de navigation -->
    <nav class="ep-navbar navbar navbar-expand-lg sticky-top">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand ep-logo" href="<?= URL_BASE ?>">
                <img src="<?= URL_BASE ?>/public/images/logo.png"
                    alt="EventPass"
                    class="ep-logo-img"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                <span class="ep-logo-texte" style="display:none;">
                    <span class="ep-logo-event">Event</span><span class="ep-logo-pass">Pass</span>
                </span>
            </a>

            <!-- Bouton menu mobile -->
            <button class="navbar-toggler ep-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMenu"
                aria-controls="navMenu" aria-expanded="false"
                aria-label="Ouvrir le menu">
                <span class="ep-toggler-icone"></span>
            </button>

            <!-- Liens de navigation -->
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php
                    // Détecter la section active depuis l'URL
                    $urlCourante = $_GET['url'] ?? 'accueil';
                    $sectionActive = explode('/', $urlCourante)[0] ?? 'accueil';
                    ?>
                    <li class="nav-item">
                        <a class="nav-link ep-nav-lien <?= ($sectionActive === 'accueil' || $urlCourante === 'accueil' ? 'actif' : '') ?>"
                            href="<?= URL_BASE ?>">
                            <i class="fa-solid fa-house"></i> <?= t('accueil') ?>
                        </a>
                    </li>

                    <?php if ($estConnecte && in_array($role, ['createur', 'admin'])): ?>
                        <li class="nav-item">
                            <a class="nav-link ep-nav-lien <?= ($sectionActive === 'evenement' ? 'actif' : '') ?>"
                                href="<?= URL_BASE ?>/evenement/liste">
                                <i class="fa-solid fa-calendar-star"></i> <?= t('mes_evenements') ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ep-nav-lien <?= ($sectionActive === 'billet' && strpos($urlCourante, 'scanner') === false ? 'actif' : '') ?>"
                                href="<?= URL_BASE ?>/billet/liste">
                                <i class="fa-solid fa-ticket"></i> <?= t('mes_billets') ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($estConnecte && in_array($role, ['createur', 'admin', 'agent_securite'])): ?>
                        <li class="nav-item">
                            <a class="nav-link ep-nav-lien <?= (strpos($urlCourante, 'scanner') !== false ? 'actif' : '') ?>"
                                href="<?= URL_BASE ?>/billet/scanner">
                                <i class="fa-solid fa-qrcode"></i> <?= t('scanner') ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($estConnecte && $role === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link ep-nav-lien <?= ($sectionActive === 'admin' ? 'actif' : '') ?>"
                                href="<?= URL_BASE ?>/admin/index">
                                <i class="fa-solid fa-shield-halved"></i> <?= t('administration') ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($estConnecte): ?>
                        <li class="nav-item">
                            <a class="nav-link ep-nav-lien <?= ($sectionActive === 'support' ? 'actif' : '') ?>"
                                href="<?= URL_BASE ?>/support/index">
                                <i class="fa-solid fa-headset"></i> <?= t('service_client') ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <!-- Partie droite : langue + auth -->
                <div class="ep-nav-droite d-flex align-items-center gap-2">

                    <!-- Sélecteur de langue -->
                    <div class="ep-langue-selector">
                        <a href="<?= URL_BASE ?>/auth/changerLangue?langue=fr"
                            class="ep-langue-btn <?= $langue === 'fr' ? 'actif' : '' ?>"
                            title="Français">🇫🇷 FR</a>
                        <a href="<?= URL_BASE ?>/auth/changerLangue?langue=en"
                            class="ep-langue-btn <?= $langue === 'en' ? 'actif' : '' ?>"
                            title="English">🇬🇧 EN</a>
                    </div>

                    <!-- Bouton mode nuit -->
                    <button id="btnModeNuit" class="ep-mode-nuit-btn" onclick="toggleModeNuit()" title="Mode nuit">
                        <i class="fa-solid fa-moon" id="iconeModeNuit"></i>
                    </button>

                    <?php if ($estConnecte): ?>
                        <span class="ep-salutation">
                            <i class="fa-solid fa-circle-user"></i>
                            <?= htmlspecialchars($_SESSION['utilisateur']['nom_utilisateur'] ?: $_SESSION['utilisateur']['nom']) ?>
                        </span>
                        <a href="<?= URL_BASE ?>/auth/deconnexion" class="btn ep-btn-deconnexion">
                            <i class="fa-solid fa-right-from-bracket"></i> <?= t('deconnexion') ?>
                        </a>
                    <?php else: ?>
                        <a href="<?= URL_BASE ?>/auth/connexion" class="btn ep-btn-outline">
                            <i class="fa-solid fa-right-to-bracket"></i> <?= t('connexion') ?>
                        </a>
                        <a href="<?= URL_BASE ?>/auth/inscription" class="btn ep-btn-principal">
                            <i class="fa-solid fa-user-plus"></i> <?= t('inscription') ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Messages flash -->
    <?php if (isset($_SESSION['message_flash'])): ?>
        <div class="ep-flash ep-flash-<?= $_SESSION['message_flash']['type'] ?> container mt-3">
            <i class="fa-solid fa-<?= $_SESSION['message_flash']['type'] === 'succes' ? 'circle-check' : ($_SESSION['message_flash']['type'] === 'info' ? 'circle-info' : 'circle-exclamation') ?>"></i>
            <?= htmlspecialchars($_SESSION['message_flash']['texte']) ?>
            <button class="ep-flash-fermer" onclick="this.parentElement.remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    <?php unset($_SESSION['message_flash']);
    endif; ?>

    <!-- Contenu principal -->
    <main class="ep-main">
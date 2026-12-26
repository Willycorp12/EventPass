<?php
$titrePage = t('connexion');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-auth-section">
    <div class="container">
        <div class="row justify-content-center py-5">
            <div class="col-lg-5 col-md-7">
                <div class="text-center mb-4">
                    <a href="<?= URL_BASE ?>" class="ep-logo-texte">
                        <span class="ep-logo-event">Event</span><span class="ep-logo-pass">Pass</span>
                    </a>
                    <p class="ep-auth-sous-titre mt-2"><?= t('bienvenue') ?> !</p>
                </div>

                <div class="ep-carte-auth">
                    <h4 class="ep-auth-titre">
                        <i class="fa-solid fa-right-to-bracket"></i> <?= t('connexion') ?>
                    </h4>

                    <form action="<?= URL_BASE ?>/auth/traiterConnexion" method="POST" novalidate>
                        <div class="ep-champ-groupe mb-3">
                            <label class="ep-label" for="identifiant">
                                <i class="fa-solid fa-envelope"></i> Email ou téléphone *
                            </label>
                            <input type="text" name="identifiant" id="identifiant" class="ep-input"
                                placeholder="vous@example.com ou +237..." required autocomplete="username">
                        </div>

                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="mot_de_passe">
                                <i class="fa-solid fa-lock"></i> Mot de passe *
                            </label>
                            <input type="password" name="mot_de_passe" id="mot_de_passe"
                                class="ep-input" required autocomplete="current-password">
                        </div>

                        <button type="submit" class="btn ep-btn-principal w-100 ep-btn-lg">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <?= t('se_connecter') ?>
                        </button>
                    </form>

                    <p class="text-center ep-auth-bas mt-4">
                        <?= t('pas_encore_compte') ?>
                        <a href="<?= URL_BASE ?>/auth/inscription" class="ep-lien-auth"><?= t('inscription') ?></a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>

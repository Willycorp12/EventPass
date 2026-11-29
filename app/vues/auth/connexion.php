<?php
$titrePage = t('connexion');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-auth-section">
    <div class="container">
        <div class="row justify-content-center align-items-center py-5">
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

                    <!-- Alerte Gmail -->
                    <div class="ep-alerte-gmail mb-3">
                        <i class="fa-brands fa-google"></i>
                        <span><?= t('gmail_requis') ?></span>
                    </div>

                    <form action="<?= URL_BASE ?>/auth/traiterConnexion"
                        method="POST" id="formuConnexion" novalidate>

                        <div class="ep-champ-groupe mb-3">
                            <label class="ep-label" for="email">
                                <i class="fa-solid fa-envelope"></i> <?= t('email') ?> <span class="ep-requis">*</span>
                            </label>
                            <input type="email" name="email" id="email" class="ep-input"
                                placeholder="votre@gmail.com"
                                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                required autocomplete="email">
                        </div>

                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="mot_de_passe">
                                <i class="fa-solid fa-lock"></i> <?= t('mot_de_passe') ?> <span class="ep-requis">*</span>
                            </label>
                            <div class="ep-input-icone-droite">
                                <input type="password" name="mot_de_passe" id="mot_de_passe" class="ep-input"
                                    placeholder="••••••••" required autocomplete="current-password">
                                <button type="button" class="ep-toggle-mdp"
                                    onclick="toggleMotDePasse('mot_de_passe', this)" tabindex="-1">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn ep-btn-principal w-100 ep-btn-lg">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <?= t('se_connecter') ?>
                        </button>
                    </form>

                    <hr class="ep-separateur">

                    <div class="text-center mb-3">
                        <a href="<?= URL_BASE ?>/visiteur/index" class="ep-lien-visiteur">
                            <i class="fa-solid fa-eye"></i>
                            <?= t('continuer_visiteur') ?>
                        </a>
                    </div>

                    <p class="text-center ep-auth-bas">
                        <?= t('pas_encore_compte') ?>
                        <a href="<?= URL_BASE ?>/auth/inscription" class="ep-lien-auth"><?= t('inscription') ?></a>
                    </p>

                    <p class="text-center ep-auth-bas mt-2" style="font-size:0.8rem;">
                        <a href="<?= URL_BASE ?>/legal/cgu" class="text-muted"><?= t('cgu') ?></a>
                        &nbsp;·&nbsp;
                        <a href="<?= URL_BASE ?>/legal/politique" class="text-muted"><?= t('politique') ?></a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
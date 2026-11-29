<?php
$titrePage = t('inscription');

// Récupérer les données sauvegardées en session (après erreur de validation)
$formData = $_SESSION['form_inscription'] ?? [];
unset($_SESSION['form_inscription']); // Nettoyer après lecture

$ancienNom            = htmlspecialchars($formData['nom']             ?? '');
$ancienEmail          = htmlspecialchars($formData['email']           ?? '');
$ancienNomUtilisateur = htmlspecialchars($formData['nom_utilisateur'] ?? '');
$ancienTelephone      = htmlspecialchars($formData['telephone']       ?? '');

require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-auth-section">
    <div class="container">
        <div class="row justify-content-center align-items-center py-5">
            <div class="col-lg-6 col-md-8">

                <div class="text-center mb-4">
                    <a href="<?= URL_BASE ?>" class="ep-logo-texte">
                        <span class="ep-logo-event">Event</span><span class="ep-logo-pass">Pass</span>
                    </a>
                    <p class="ep-auth-sous-titre mt-2"><?= t('inscription') ?> — EventPass</p>
                </div>

                <div class="ep-carte-auth">
                    <h4 class="ep-auth-titre">
                        <i class="fa-solid fa-user-plus"></i> <?= t('inscription') ?>
                    </h4>

                    <!-- Alerte Gmail -->
                    <div class="ep-alerte-gmail mb-3">
                        <i class="fa-brands fa-google"></i>
                        <span><?= t('gmail_requis') ?></span>
                    </div>

                    <form action="<?= URL_BASE ?>/auth/traiterInscription"
                        method="POST" id="formuInscription" novalidate>

                        <div class="row g-3">

                            <!-- Nom complet -->
                            <div class="col-12">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="nom">
                                        <i class="fa-solid fa-user"></i> <?= t('nom') ?> <span class="ep-requis">*</span>
                                    </label>
                                    <input type="text" name="nom" id="nom" class="ep-input"
                                        placeholder="Jean Dupont"
                                        value="<?= $ancienNom ?>"
                                        required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="email">
                                        <i class="fa-solid fa-envelope"></i> <?= t('email') ?> <span class="ep-requis">*</span>
                                    </label>
                                    <input type="email" name="email" id="email" class="ep-input"
                                        placeholder="votre@gmail.com"
                                        value="<?= $ancienEmail ?>"
                                        required>
                                </div>
                            </div>

                            <!-- Téléphone -->
                            <div class="col-md-6">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="telephone">
                                        <i class="fa-solid fa-phone"></i> <?= t('telephone') ?>
                                    </label>
                                    <input type="tel" name="telephone" id="telephone" class="ep-input"
                                        placeholder="+237 6XX XXX XXX"
                                        value="<?= $ancienTelephone ?>">
                                </div>
                            </div>

                            <!-- Nom d'utilisateur -->
                            <div class="col-12">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="nom_utilisateur">
                                        <i class="fa-solid fa-at"></i> <?= t('nom_utilisateur') ?> <span class="ep-requis">*</span>
                                    </label>
                                    <input type="text" name="nom_utilisateur" id="nom_utilisateur" class="ep-input"
                                        placeholder="mon_pseudo"
                                        value="<?= $ancienNomUtilisateur ?>"
                                        required>
                                </div>
                            </div>

                            <!-- Mot de passe -->
                            <div class="col-md-6">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="mot_de_passe">
                                        <i class="fa-solid fa-lock"></i> <?= t('mot_de_passe') ?> <span class="ep-requis">*</span>
                                    </label>
                                    <div class="ep-input-icone-droite">
                                        <input type="password" name="mot_de_passe" id="mot_de_passe" class="ep-input"
                                            placeholder="Min. 6 caractères" required>
                                        <button type="button" class="ep-toggle-mdp"
                                            onclick="toggleMotDePasse('mot_de_passe', this)" tabindex="-1">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Confirmation mot de passe -->
                            <div class="col-md-6">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="confirmation_mot_de_passe">
                                        <i class="fa-solid fa-lock-open"></i> Confirmation <span class="ep-requis">*</span>
                                    </label>
                                    <div class="ep-input-icone-droite">
                                        <input type="password" name="confirmation_mot_de_passe"
                                            id="confirmation_mot_de_passe" class="ep-input"
                                            placeholder="Répétez le mot de passe" required>
                                        <button type="button" class="ep-toggle-mdp"
                                            onclick="toggleMotDePasse('confirmation_mot_de_passe', this)" tabindex="-1">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Indicateur force mot de passe -->
                            <div class="col-12">
                                <div class="ep-force-mdp" id="forceMdp">
                                    <div class="ep-force-barre">
                                        <div class="ep-force-niveau" id="niveauForce"></div>
                                    </div>
                                    <small class="ep-force-texte" id="texteForce"></small>
                                </div>
                            </div>

                            <!-- Acceptation CGU -->
                            <div class="col-12">
                                <div class="ep-cgu-bloc">
                                    <label class="ep-cgu-label">
                                        <input type="checkbox" name="cgu_acceptee" id="cgu_acceptee" required>
                                        <span>
                                            <?= t('accepter_cgu') ?> —
                                            <a href="<?= URL_BASE ?>/legal/cgu" target="_blank"><?= t('cgu') ?></a>
                                            et
                                            <a href="<?= URL_BASE ?>/legal/politique" target="_blank"><?= t('politique') ?></a>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 mt-2">
                                <button type="submit" class="btn ep-btn-principal w-100 ep-btn-lg">
                                    <i class="fa-solid fa-user-plus"></i>
                                    Créer mon compte
                                </button>
                            </div>
                        </div>
                    </form>

                    <hr class="ep-separateur">

                    <div class="text-center mb-3">
                        <a href="<?= URL_BASE ?>/visiteur/index" class="ep-lien-visiteur">
                            <i class="fa-solid fa-eye"></i>
                            <?= t('continuer_visiteur') ?>
                        </a>
                    </div>

                    <p class="text-center ep-auth-bas">
                        <?= t('deja_compte') ?>
                        <a href="<?= URL_BASE ?>/auth/connexion" class="ep-lien-auth"><?= t('se_connecter') ?></a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
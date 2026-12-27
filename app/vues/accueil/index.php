<?php
// ============================================================
// EVENTPASS v2 — Page d'accueil
// Fichier : app/vues/accueil/index.php
// ============================================================
$titrePage = t('accueil');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<!-- ======================================================
     SECTION HÉRO
====================================================== -->
<section class="ep-hero">
    <div class="ep-hero-fond"></div>
    <div class="container ep-hero-contenu">
        <div class="row align-items-center min-vh-80">
            <div class="col-lg-7" data-animation="glisser-gauche">

                <div class="ep-hero-badge mb-3">
                    <i class="fa-solid fa-bolt"></i>
                    <?= t('hero_badge') ?>
                </div>

                <h1 class="ep-hero-titre">
                    <?= t('hero_titre_1') ?><br>
                    <span class="ep-texte-accent"><?= t('hero_titre_accent') ?></span>
                </h1>

                <p class="ep-hero-sous-titre">
                    <strong>EventPass</strong> — <?= t('hero_sous_titre') ?><br>
                    Créez un événement gratuitement, choisissez votre prix et générez chaque billet après réservation.
                </p>

                <div class="ep-hero-actions d-flex flex-wrap gap-3 mt-4">
                    <?php if (!isset($_SESSION['utilisateur'])): ?>
                        <a href="<?= URL_BASE ?>/auth/inscription" class="btn ep-btn-principal ep-btn-lg">
                            <i class="fa-solid fa-rocket"></i> <?= t('hero_commencer') ?>
                        </a>
                        <a href="<?= URL_BASE ?>/visiteur/index" class="btn ep-btn-outline ep-btn-lg">
                            <i class="fa-solid fa-eye"></i> <?= t('hero_visiteur') ?>
                        </a>
                    <?php else: ?>
                        <a href="<?= URL_BASE ?>/evenement/creer" class="btn ep-btn-principal ep-btn-lg">
                            <i class="fa-solid fa-plus-circle"></i> <?= t('creer_evenement') ?>
                        </a>
                        <a href="<?= URL_BASE ?>/createur/index" class="btn ep-btn-outline ep-btn-lg">
                            <i class="fa-solid fa-gauge"></i> <?= t('hero_mon_tableau') ?>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Statistiques rapides -->
                <div class="ep-hero-stats d-flex flex-wrap gap-4 mt-5">
                    <div class="ep-stat-item">
                        <span class="ep-stat-nombre">100%</span>
                        <span class="ep-stat-label"><?= t('hero_stat_numerique') ?></span>
                    </div>
                    <div class="ep-stat-separateur"></div>
                    <div class="ep-stat-item">
                        <span class="ep-stat-nombre">QR</span>
                        <span class="ep-stat-label"><?= t('hero_stat_securise') ?></span>
                    </div>
                    <div class="ep-stat-separateur"></div>
                    <div class="ep-stat-item">
                        <span class="ep-stat-nombre">24/7</span>
                        <span class="ep-stat-label">Réservation en ligne</span>
                    </div>
                </div>
            </div>

            <!-- Illustration droite -->
            <div class="col-lg-5 col-md-12 d-flex justify-content-center mt-4 mt-lg-0">
                <div class="ep-hero-illustration">
                    <div class="ep-billet-flottant">
                        <div class="ep-billet-demo">
                            <div class="ep-billet-demo-entete">
                                <span class="ep-logo-event">Event</span><span class="ep-logo-pass">Pass</span>
                            </div>
                            <div class="ep-billet-demo-info">
                                <p><i class="fa-solid fa-calendar"></i> <?= t('hero_demo_date') ?></p>
                                <p><i class="fa-solid fa-location-dot"></i> <?= t('hero_demo_lieu') ?></p>
                                <p><i class="fa-solid fa-clock"></i> <?= t('hero_demo_heure') ?></p>
                                <p><i class="fa-solid fa-user"></i> <?= t('hero_demo_invite') ?></p>
                            </div>
                            <div class="ep-billet-demo-qr">
                                <svg width="120" height="120" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" style="border-radius:8px;">
                                    <rect width="120" height="120" fill="white" />
                                    <rect x="10" y="10" width="35" height="35" fill="none" stroke="#003399" stroke-width="4" />
                                    <rect x="18" y="18" width="19" height="19" fill="#003399" />
                                    <rect x="75" y="10" width="35" height="35" fill="none" stroke="#003399" stroke-width="4" />
                                    <rect x="83" y="18" width="19" height="19" fill="#003399" />
                                    <rect x="10" y="75" width="35" height="35" fill="none" stroke="#003399" stroke-width="4" />
                                    <rect x="18" y="83" width="19" height="19" fill="#003399" />
                                    <rect x="55" y="10" width="8" height="8" fill="#003399" />
                                    <rect x="55" y="22" width="8" height="8" fill="#003399" />
                                    <rect x="55" y="34" width="8" height="8" fill="#003399" />
                                    <rect x="55" y="55" width="8" height="8" fill="#003399" />
                                    <rect x="67" y="55" width="8" height="8" fill="#003399" />
                                    <rect x="79" y="55" width="8" height="8" fill="#003399" />
                                    <rect x="91" y="55" width="8" height="8" fill="#003399" />
                                    <rect x="55" y="67" width="8" height="8" fill="#003399" />
                                    <rect x="79" y="67" width="8" height="8" fill="#003399" />
                                    <rect x="55" y="79" width="8" height="8" fill="#003399" />
                                    <rect x="67" y="79" width="8" height="8" fill="#003399" />
                                    <rect x="91" y="79" width="8" height="8" fill="#003399" />
                                    <rect x="55" y="91" width="8" height="8" fill="#003399" />
                                    <rect x="79" y="91" width="8" height="8" fill="#003399" />
                                    <rect x="55" y="103" width="8" height="8" fill="#003399" />
                                    <rect x="91" y="103" width="8" height="8" fill="#003399" />
                                </svg>
                            </div>
                            <div class="ep-billet-demo-statut valide">
                                <i class="fa-solid fa-circle-check"></i> <?= t('hero_billet_valide') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vague de séparation -->
    <div class="ep-hero-vague">
        <svg viewBox="0 0 1440 100" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,60 C480,100 960,20 1440,60 L1440,100 L0,100 Z" fill="var(--ep-blanc)" />
        </svg>
    </div>
</section>

<!-- ======================================================
     ÉVÉNEMENTS DISPONIBLES
====================================================== -->
<section class="ep-section">
    <div class="container">
        <div class="ep-section-titre text-center mb-5">
            <span class="ep-section-badge">Réservez maintenant</span>
            <h2>Événements disponibles</h2>
        </div>

        <?php if (!empty($evenements)): ?>
            <div class="row g-4">
                <?php foreach ($evenements as $evt): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="ep-carte-evenement">
                            <?php if (!empty($evt['image'])): ?>
                                <img src="<?= URL_BASE ?>/<?= htmlspecialchars($evt['image']) ?>"
                                    alt="<?= htmlspecialchars($evt['nom_evenement']) ?>"
                                    style="width:100%;height:160px;object-fit:cover;border-radius:var(--ep-rayon) var(--ep-rayon) 0 0;margin:-1.5rem -1.5rem 1rem;width:calc(100% + 3rem);">
                            <?php endif; ?>
                            <h5><?= htmlspecialchars($evt['nom_evenement']) ?></h5>
                            <p style="color:var(--ep-gris)">
                                <i class="fa-solid fa-calendar"></i>
                                <?= date('d/m/Y', strtotime($evt['date_evenement'])) ?>
                                — <?= htmlspecialchars($evt['lieu']) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <strong style="color:var(--ep-bleu-vif)">
                                    <?= (int)$evt['prix_billet'] > 0
                                        ? number_format($evt['prix_billet'], 0, ',', ' ') . ' FCFA'
                                        : 'Gratuit' ?>
                                </strong>
                                <span><?= (int)$evt['nombre_billets'] ?> places</span>
                            </div>
                            <a href="<?= URL_BASE ?>/evenement/detail/<?= $evt['id_evenement'] ?>"
                                class="btn ep-btn-principal w-100 mt-3">
                                Voir et réserver
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="ep-vide text-center py-5">
                <p style="color:var(--ep-gris)">Aucun événement disponible pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ======================================================
     SECTION AVANTAGES
====================================================== -->
<section class="ep-section ep-avantages">
    <div class="container">
        <div class="ep-section-titre text-center mb-5">
            <span class="ep-section-badge"><?= t('avantages_badge') ?></span>
            <h2><?= t('avantages_titre') ?></h2>
        </div>

        <div class="row g-4">
            <?php
            $avantages = [
                ['icone' => 'fa-ticket',   'couleur' => 'bleu',   'titre' => t('avantage_1_titre'), 'texte' => t('avantage_1_texte')],
                ['icone' => 'fa-palette',  'couleur' => 'cyan',   'titre' => t('avantage_2_titre'), 'texte' => t('avantage_2_texte')],
                ['icone' => 'fa-qrcode',   'couleur' => 'vert',   'titre' => t('avantage_3_titre'), 'texte' => t('avantage_3_texte')],
                ['icone' => 'fa-chart-bar', 'couleur' => 'orange', 'titre' => t('avantage_4_titre'), 'texte' => t('avantage_4_texte')],
                ['icone' => 'fa-robot',    'couleur' => 'rouge',  'titre' => t('avantage_5_titre'), 'texte' => t('avantage_5_texte')],
                ['icone' => 'fa-headset',  'couleur' => 'violet', 'titre' => t('avantage_6_titre'), 'texte' => t('avantage_6_texte')],
            ];
            foreach ($avantages as $av): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="ep-carte-avantage ep-carte-<?= $av['couleur'] ?>">
                        <div class="ep-carte-icone">
                            <i class="fa-solid <?= $av['icone'] ?>"></i>
                        </div>
                        <h5 class="ep-carte-titre"><?= $av['titre'] ?></h5>
                        <p class="ep-carte-texte"><?= $av['texte'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ======================================================
     SECTION COMMENTAIRES
====================================================== -->
<section class="ep-section ep-commentaires-section">
    <div class="container">
        <div class="ep-section-titre text-center mb-5">
            <span class="ep-section-badge"><?= t('commentaires_badge') ?></span>
            <h2><?= t('commentaires_titre') ?>
                <span class="ep-compteur-badge" id="compteurCommentaires">
                    <?= $nombreCommentaires ?? 0 ?>
                </span>
            </h2>
        </div>

        <div class="row g-4">
            <!-- Formulaire de commentaire -->
            <div class="col-lg-5">
                <div class="ep-commentaire-formulaire">
                    <h5><i class="fa-solid fa-pen-to-square"></i> <?= t('commentaire_laisser') ?></h5>

                    <?php if (!isset($_SESSION['utilisateur'])): ?>
                        <div class="ep-info-connexion">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>
                                <?= t('commentaire_connecte') ?>
                                <a href="<?= URL_BASE ?>/auth/connexion"><?= t('commentaire_connecte2') ?></a>
                                <?= t('commentaire_connecte3') ?>
                            </span>
                        </div>
                    <?php endif; ?>

                    <?php if (!isset($_SESSION['utilisateur'])): ?>
                        <form action="<?= URL_BASE ?>/auth/connexion" method="GET" id="formuCommentaire">
                        <?php else: ?>
                            <form action="<?= URL_BASE ?>/commentaire/ajouter" method="POST" id="formuCommentaire">
                                <input type="hidden" name="id_personne" value="<?= $_SESSION['utilisateur']['id_personne'] ?>">
                            <?php endif; ?>

                            <div class="ep-champ mb-3">
                                <textarea name="message" class="ep-textarea" rows="4"
                                    placeholder="<?= t('commentaire_placeholder') ?>"
                                    maxlength="500" id="zoneCommentaire"></textarea>
                                <small class="ep-compteur-chars">
                                    <span id="nbChars">0</span>/500 <?= t('commentaire_chars') ?>
                                </small>
                            </div>
                            <button type="submit" class="btn ep-btn-principal w-100">
                                <i class="fa-solid fa-paper-plane"></i> <?= t('commentaire_publier') ?>
                            </button>
                            </form>
                </div>
            </div>

            <!-- Liste des commentaires -->
            <div class="col-lg-7">
                <div class="ep-liste-commentaires" id="listeCommentaires">
                    <?php if (!empty($commentaires)): ?>
                        <?php foreach ($commentaires as $com): ?>
                            <div class="ep-commentaire-item">
                                <div class="ep-com-avatar">
                                    <?= strtoupper(substr($com['nom'] ?? 'U', 0, 1)) ?>
                                </div>
                                <div class="ep-com-corps">
                                    <div class="ep-com-entete">
                                        <strong><?= htmlspecialchars($com['nom'] ?? 'Utilisateur') ?></strong>
                                        <span class="ep-com-date">
                                            <?= date('d/m/Y', strtotime($com['date_commentaire'])) ?>
                                        </span>
                                    </div>
                                    <p class="ep-com-message"><?= htmlspecialchars($com['message']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="ep-vide text-center py-5">
                            <i class="fa-solid fa-comments fa-3x mb-3"></i>
                            <p><?= t('commentaire_aucun') ?><br><?= t('commentaire_premier') ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================================================
     SECTION APPEL À L'ACTION
====================================================== -->
<section class="ep-section ep-cta">
    <div class="container text-center">
        <div class="ep-cta-contenu">
            <i class="fa-solid fa-ticket fa-3x mb-4 ep-cta-icone"></i>
            <h2 class="ep-cta-titre"><?= t('cta_titre') ?></h2>
            <p class="ep-cta-texte"><?= t('cta_texte') ?></p>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
                <a href="<?= URL_BASE ?>/auth/inscription" class="btn ep-btn-blanc ep-btn-lg">
                    <i class="fa-solid fa-user-plus"></i> <?= t('cta_creer_compte') ?>
                </a>
                <a href="<?= URL_BASE ?>/auth/connexion" class="btn ep-btn-outline-blanc ep-btn-lg">
                    <i class="fa-solid fa-right-to-bracket"></i> <?= t('cta_se_connecter') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    document.getElementById('zoneCommentaire')?.addEventListener('input', function() {
        document.getElementById('nbChars').textContent = this.value.length;
    });
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
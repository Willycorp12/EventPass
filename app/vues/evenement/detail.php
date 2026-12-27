<?php
$titrePage = htmlspecialchars($evenement['nom_evenement']);
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';

$estCreateur = isset($_SESSION['createur']['id_createur'])
    && (int)$_SESSION['createur']['id_createur'] === (int)$evenement['id_createur'];
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <a href="<?= URL_BASE ?><?= $estCreateur ? '/evenement/liste' : '' ?>" class="ep-lien-retour mb-4 d-inline-block">
                    <i class="fa-solid fa-arrow-left"></i> <?= $estCreateur ? 'Mes événements' : 'Retour aux événements' ?>
                </a>

                <div class="ep-carte-formulaire">

                    <?php if ($evenement['image']): ?>
                        <img src="<?= URL_BASE ?>/<?= htmlspecialchars($evenement['image']) ?>"
                            alt="<?= htmlspecialchars($evenement['nom_evenement']) ?>"
                            style="width:100%;height:200px;object-fit:cover;border-radius:var(--ep-rayon);margin-bottom:1.5rem;">
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
                        <div>
                            <h3 style="color:var(--ep-bleu-fonce);"><?= htmlspecialchars($evenement['nom_evenement']) ?></h3>
                            <?php if ($evenement['description']): ?>
                                <p style="color:var(--ep-gris);"><?= htmlspecialchars($evenement['description']) ?></p>
                            <?php endif; ?>
                        </div>
                        <span class="ep-section-badge"><?= $evenement['template'] ?? 'standard' ?></span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="ep-info-item">
                                <span class="ep-info-label"><i class="fa-solid fa-calendar"></i> Date</span>
                                <span class="ep-info-valeur"><?= date('d/m/Y', strtotime($evenement['date_evenement'])) ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="ep-info-item">
                                <span class="ep-info-label"><i class="fa-solid fa-clock"></i> Heure</span>
                                <span class="ep-info-valeur"><?= substr($evenement['heure'], 0, 5) ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="ep-info-item">
                                <span class="ep-info-label"><i class="fa-solid fa-location-dot"></i> Lieu</span>
                                <span class="ep-info-valeur"><?= htmlspecialchars($evenement['lieu']) ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="ep-info-item">
                                <span class="ep-info-label"><i class="fa-solid fa-ticket"></i> Billets</span>
                                <span class="ep-info-valeur"><?= $evenement['nombre_billets'] ?> disponibles</span>
                            </div>
                        </div>
                    </div>

                    <?php if ($estCreateur): ?>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="<?= URL_BASE ?>/billet/liste?evenement=<?= $evenement['id_evenement'] ?>"
                                class="btn ep-btn-principal">
                                <i class="fa-solid fa-ticket"></i> Voir les billets vendus
                            </a>
                            <a href="<?= URL_BASE ?>/analytics/index/<?= $evenement['id_evenement'] ?>"
                                class="btn ep-btn-outline">
                                <i class="fa-solid fa-chart-bar"></i> Analytics
                            </a>
                            <a href="<?= URL_BASE ?>/billet/scanner"
                                class="btn ep-btn-outline">
                                <i class="fa-solid fa-qrcode"></i> Scanner
                            </a>
                        </div>
                    <?php elseif ($evenement['nombre_billets'] > 0 && $evenement['statut'] === 'actif'): ?>
                        <div class="ep-carte-resume mt-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h5 class="mb-1">Réservez votre billet</h5>
                                    <p class="mb-0" style="color:var(--ep-gris)">
                                        <?= number_format($evenement['prix_billet'], 0, ',', ' ') ?> FCFA par billet
                                    </p>
                                </div>
                                <a href="<?= URL_BASE ?>/reservation/creer/<?= $evenement['id_evenement'] ?>"
                                    class="btn ep-btn-principal">
                                    <i class="fa-solid fa-ticket"></i> Réserver maintenant
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="ep-info-billet mt-4">
                            <i class="fa-solid fa-circle-info"></i>
                            Cet événement n'accepte plus de réservations.
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
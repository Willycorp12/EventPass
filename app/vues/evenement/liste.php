<?php
$titrePage = t('mes_evenements');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">

        <div class="ep-page-entete mb-4">
            <div>
                <h2><i class="fa-solid fa-calendar-star"></i> <?= t('mes_evenements') ?></h2>
                <p class="ep-page-desc">Gérez tous vos événements.</p>
            </div>
            <a href="<?= URL_BASE ?>/paiement/formulaire" class="btn ep-btn-principal">
                <i class="fa-solid fa-plus"></i> <?= t('creer_evenement') ?>
            </a>
        </div>

        <?php if (empty($evenements)): ?>
            <div class="ep-vide text-center py-5">
                <i class="fa-solid fa-calendar-xmark fa-3x mb-3" style="color:var(--ep-bleu-pale)"></i>
                <h5 style="color:var(--ep-gris)">Aucun événement</h5>
                <p style="color:var(--ep-gris)">Créez votre premier événement pour commencer.</p>
                <a href="<?= URL_BASE ?>/paiement/formulaire" class="btn ep-btn-principal mt-2">
                    <i class="fa-solid fa-plus"></i> Créer un événement
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($evenements as $evt): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="ep-carte-evenement">

                            <?php if ($evt['image']): ?>
                                <img src="<?= URL_BASE ?>/<?= htmlspecialchars($evt['image']) ?>"
                                    alt="<?= htmlspecialchars($evt['nom_evenement']) ?>"
                                    style="width:100%;height:140px;object-fit:cover;border-radius:var(--ep-rayon) var(--ep-rayon) 0 0;margin:-1.5rem -1.5rem 1rem;width:calc(100% + 3rem);">
                            <?php endif; ?>

                            <div class="ep-evt-entete">
                                <span class="ep-evt-date">
                                    <i class="fa-solid fa-calendar"></i>
                                    <?= date('d/m/Y', strtotime($evt['date_evenement'])) ?>
                                </span>
                                <span class="ep-evt-heure">
                                    <i class="fa-solid fa-clock"></i>
                                    <?= substr($evt['heure'], 0, 5) ?>
                                </span>
                            </div>

                            <h6 class="ep-evt-nom"><?= htmlspecialchars($evt['nom_evenement']) ?></h6>

                            <div class="ep-evt-lieu">
                                <i class="fa-solid fa-location-dot"></i>
                                <?= htmlspecialchars($evt['lieu']) ?>
                            </div>

                            <!-- Template badge -->
                            <?php if (($evt['template'] ?? 'standard') !== 'standard'): ?>
                                <div class="mb-2">
                                    <span class="ep-section-badge" style="font-size:0.72rem;">
                                        <?= $evt['template'] ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <!-- Statut événement -->
                            <?php if (($evt['statut'] ?? 'actif') !== 'actif'): ?>
                                <div class="mb-2">
                                    <span class="ep-statut-badge ep-statut-utilise">
                                        <?= $evt['statut'] ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <div class="ep-evt-stats">
                                <div class="ep-evt-stat">
                                    <i class="fa-solid fa-ticket"></i>
                                    <span><?= $evt['nombre_billets'] ?> billets</span>
                                </div>
                                <div class="ep-evt-stat">
                                    <i class="fa-solid fa-coins"></i>
                                    <span><?= number_format($evt['prix_billet'], 0, ',', ' ') ?> FCFA</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-3 flex-wrap">
                                <a href="<?= URL_BASE ?>/billet/generer/<?= $evt['id_evenement'] ?>"
                                    class="btn ep-btn-outline btn-sm flex-fill text-center">
                                    <i class="fa-solid fa-ticket"></i> Billets
                                </a>
                                <a href="<?= URL_BASE ?>/analytics/index/<?= $evt['id_evenement'] ?>"
                                    class="btn ep-btn-principal btn-sm flex-fill text-center">
                                    <i class="fa-solid fa-chart-bar"></i> Analytics
                                </a>
                                <a href="<?= URL_BASE ?>/evenement/annuler/<?= $evt['id_evenement'] ?>"
                                    class="btn ep-btn-danger btn-sm"
                                    onclick="return confirm('Annuler cet événement ? Les billets resteront valides.')">
                                    <i class="fa-solid fa-ban"></i>
                                </a>
                                <a href="<?= URL_BASE ?>/evenement/supprimer/<?= $evt['id_evenement'] ?>"
                                    class="btn ep-btn-danger btn-sm"
                                    onclick="return confirm('Supprimer définitivement cet événement ?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
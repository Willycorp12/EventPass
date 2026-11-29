<?php
$titrePage = "Rapport — " . ($rapport['evenement']['nom_evenement'] ?? '');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
$evt = $rapport['evenement'];
?>

<section class="ep-section-page">
    <div class="container">

        <div class="ep-page-entete mb-5">
            <a href="<?= URL_BASE ?>/evenement/liste" class="ep-btn-retour mb-3">
                <i class="fa-solid fa-arrow-left"></i> Retour aux événements
            </a>
            <h2><i class="fa-solid fa-chart-bar"></i> Rapport d'événement</h2>
            <p class="ep-page-desc"><?= htmlspecialchars($evt['nom_evenement']) ?></p>
        </div>

        <!-- Cartes de statistiques -->
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-bleu">
                    <div class="ep-stat-carte-icone">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                    <div class="ep-stat-carte-valeur"><?= $rapport['total_billets'] ?></div>
                    <div class="ep-stat-carte-label">Total billets</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-vert">
                    <div class="ep-stat-carte-icone">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="ep-stat-carte-valeur"><?= $rapport['billets_utilises'] ?></div>
                    <div class="ep-stat-carte-label">Billets utilisés</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-orange">
                    <div class="ep-stat-carte-icone">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <div class="ep-stat-carte-valeur"><?= $rapport['billets_restants'] ?></div>
                    <div class="ep-stat-carte-label">Billets restants</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-violet">
                    <div class="ep-stat-carte-icone">
                        <i class="fa-solid fa-percent"></i>
                    </div>
                    <div class="ep-stat-carte-valeur"><?= $rapport['taux_presence'] ?>%</div>
                    <div class="ep-stat-carte-label">Taux de présence</div>
                </div>
            </div>
        </div>

        <!-- Barre de progression -->
        <div class="ep-carte-formulaire mb-4">
            <h6 class="mb-3"><i class="fa-solid fa-chart-line"></i> Taux de présence</h6>
            <div class="ep-progress-barre">
                <div class="ep-progress-niveau"
                     style="width: <?= $rapport['taux_presence'] ?>%">
                    <?= $rapport['taux_presence'] ?>%
                </div>
            </div>
            <div class="d-flex justify-content-between mt-2">
                <small style="color:var(--ep-gris)">0%</small>
                <small style="color:var(--ep-gris)">100%</small>
            </div>
        </div>

        <!-- Infos de l'événement -->
        <div class="ep-carte-formulaire">
            <h6 class="mb-3"><i class="fa-solid fa-calendar-star"></i> Informations de l'événement</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="ep-info-item">
                        <span class="ep-info-label">Nom</span>
                        <span class="ep-info-valeur"><?= htmlspecialchars($evt['nom_evenement']) ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ep-info-item">
                        <span class="ep-info-label">Date</span>
                        <span class="ep-info-valeur">
                            <?= date('d/m/Y', strtotime($evt['date_evenement'])) ?>
                            à <?= substr($evt['heure'], 0, 5) ?>
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ep-info-item">
                        <span class="ep-info-label">Lieu</span>
                        <span class="ep-info-valeur"><?= htmlspecialchars($evt['lieu']) ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ep-info-item">
                        <span class="ep-info-label">Recette totale</span>
                        <span class="ep-info-valeur" style="color:var(--ep-bleu-vif);font-weight:700">
                            <?= number_format($evt['nombre_billets'] * $evt['prix_billet'], 0, ',', ' ') ?> FCFA
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
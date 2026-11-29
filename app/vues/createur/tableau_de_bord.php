<?php
// Variables injectées par ControleurCreateur::index()

/** @var int   $totalEvenements */
/** @var int   $totalBillets */
/** @var int   $totalBilletsUtilises */
/** @var int   $totalPaiements */
/** @var array $evenements */
/** @var array $notifications */
/** @var int   $nbNotificationsNlues */
/** @var array|null $prochainEvenement */

$titrePage = t('tableau_de_bord');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">

        <!-- En-tête -->
        <div class="ep-dashboard-entete mb-5">
            <div>
                <h2>
                    <i class="fa-solid fa-gauge"></i>
                    <?= t('bienvenue') ?>, <?= htmlspecialchars($_SESSION['utilisateur']['nom']) ?> !
                </h2>
                <p class="ep-page-desc">Voici un aperçu de votre activité.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= URL_BASE ?>/paiement/formulaire" class="btn ep-btn-principal">
                    <i class="fa-solid fa-plus"></i> <?= t('creer_evenement') ?>
                </a>
                <a href="<?= URL_BASE ?>/billet/scanner" class="btn ep-btn-outline">
                    <i class="fa-solid fa-qrcode"></i> <?= t('scanner') ?>
                </a>
                <a href="<?= URL_BASE ?>/support/index" class="btn ep-btn-outline">
                    <i class="fa-solid fa-headset"></i> <?= t('service_client') ?>
                </a>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-bleu">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-calendar-star"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $totalEvenements ?></div>
                    <div class="ep-stat-carte-label"><?= t('evenements') ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-vert">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-ticket"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $totalBillets ?></div>
                    <div class="ep-stat-carte-label"><?= t('billets_generes') ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-orange">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $totalBilletsUtilises ?></div>
                    <div class="ep-stat-carte-label"><?= t('billets_scannes') ?></div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-violet">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-coins"></i></div>
                    <div class="ep-stat-carte-valeur"><?= number_format($totalPaiements, 0, ',', ' ') ?></div>
                    <div class="ep-stat-carte-label"><?= t('fcfa_payes') ?></div>
                </div>
            </div>
        </div>

        <div class="row g-4">

            <!-- Événements récents -->
            <div class="col-lg-7">
                <div class="ep-carte-formulaire h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6><i class="fa-solid fa-calendar-star"></i> <?= t('mes_evenements') ?></h6>
                        <a href="<?= URL_BASE ?>/evenement/liste" class="ep-lien-auth">
                            <?= t('voir_tout') ?> <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <?php if (empty($evenements)): ?>
                        <div class="ep-vide text-center py-4">
                            <i class="fa-solid fa-calendar-xmark fa-2x mb-2" style="color:var(--ep-bleu-pale)"></i>
                            <p style="color:var(--ep-gris)"><?= t('aucun_evenement') ?></p>
                            <a href="<?= URL_BASE ?>/paiement/formulaire" class="btn ep-btn-principal btn-sm mt-2">
                                <i class="fa-solid fa-plus"></i> <?= t('creer_evenement') ?>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="ep-liste-evenements">
                            <?php foreach (array_slice($evenements, 0, 5) as $evt): ?>
                                <div class="ep-evt-ligne">
                                    <div class="ep-evt-ligne-info">
                                        <strong><?= htmlspecialchars($evt['nom_evenement']) ?></strong>
                                        <small style="color:var(--ep-gris)">
                                            <i class="fa-solid fa-calendar"></i>
                                            <?= date('d/m/Y', strtotime($evt['date_evenement'])) ?>
                                            — <?= htmlspecialchars($evt['lieu']) ?>
                                            <?php if (($evt['template'] ?? 'standard') !== 'standard'): ?>
                                                <span class="ep-section-badge ms-1" style="font-size:0.7rem;">
                                                    <?= $evt['template'] ?>
                                                </span>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= URL_BASE ?>/billet/liste?evenement=<?= $evt['id_evenement'] ?>"
                                            class="btn ep-btn-outline btn-sm">
                                            <i class="fa-solid fa-ticket"></i>
                                        </a>
                                        <a href="<?= URL_BASE ?>/analytics/index/<?= $evt['id_evenement'] ?>"
                                            class="btn ep-btn-principal btn-sm">
                                            <i class="fa-solid fa-chart-bar"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Notifications -->
            <div class="col-lg-5">
                <div class="ep-carte-formulaire h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6>
                            <i class="fa-solid fa-bell"></i> <?= t('notifications') ?>
                            <?php if ($nbNotificationsNlues > 0): ?>
                                <span class="ep-compteur-badge"><?= $nbNotificationsNlues ?></span>
                            <?php endif; ?>
                        </h6>
                    </div>

                    <?php if (empty($notifications)): ?>
                        <div class="ep-vide text-center py-4">
                            <i class="fa-solid fa-bell-slash fa-2x mb-2" style="color:var(--ep-bleu-pale)"></i>
                            <p style="color:var(--ep-gris)"><?= t('aucune_notification') ?></p>
                        </div>
                    <?php else: ?>
                        <div class="ep-liste-notifs">
                            <?php foreach ($notifications as $notif): ?>
                                <div class="ep-notif-item <?= $notif['statut'] === 'non_lu' ? 'non-lue' : '' ?>">
                                    <div class="ep-notif-icone">
                                        <i class="fa-solid fa-bell"></i>
                                    </div>
                                    <div class="ep-notif-corps">
                                        <p><?= htmlspecialchars($notif['message']) ?></p>
                                        <small><?= date('d/m/Y à H:i', strtotime($notif['date_notification'])) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Prochain événement -->
        <?php if ($prochainEvenement): ?>
            <div class="ep-prochain-evenement mt-4">
                <div class="ep-prochain-badge">
                    <i class="fa-solid fa-rocket"></i> <?= t('prochain_evenement') ?>
                </div>
                <h5><?= htmlspecialchars($prochainEvenement['nom_evenement']) ?></h5>
                <div class="ep-prochain-infos">
                    <span><i class="fa-solid fa-calendar"></i> <?= date('d/m/Y', strtotime($prochainEvenement['date_evenement'])) ?></span>
                    <span><i class="fa-solid fa-clock"></i> <?= substr($prochainEvenement['heure'], 0, 5) ?></span>
                    <span><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($prochainEvenement['lieu']) ?></span>
                    <span><i class="fa-solid fa-ticket"></i> <?= $prochainEvenement['nombre_billets'] ?> <?= t('stat_billets') ?></span>
                </div>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <a href="<?= URL_BASE ?>/billet/scanner" class="btn ep-btn-blanc">
                        <i class="fa-solid fa-qrcode"></i> <?= t('scanner_billets') ?>
                    </a>
                    <a href="<?= URL_BASE ?>/analytics/index/<?= $prochainEvenement['id_evenement'] ?>"
                        class="btn ep-btn-outline-blanc">
                        <i class="fa-solid fa-chart-bar"></i> <?= t('analytics_titre') ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
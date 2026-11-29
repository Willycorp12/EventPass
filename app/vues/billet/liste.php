<?php
$titrePage = t('mes_billets');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';

// Regrouper les billets par événement si on vient de la liste globale
$parEvenement = [];
if (!empty($billets)) {
    foreach ($billets as $b) {
        $parEvenement[$b['id_evenement']][] = $b;
    }
}
?>

<section class="ep-section-page">
    <div class="container">

        <div class="ep-page-entete mb-4">
            <div>
                <h2><i class="fa-solid fa-ticket"></i> <?= t('mes_billets') ?></h2>
                <p class="ep-page-desc">Gérez et distribuez vos billets d'invitation.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= URL_BASE ?>/billet/scanner" class="btn ep-btn-outline">
                    <i class="fa-solid fa-qrcode"></i> Scanner
                </a>
                <a href="<?= URL_BASE ?>/paiement/formulaire" class="btn ep-btn-principal">
                    <i class="fa-solid fa-plus"></i> Nouvel événement
                </a>
            </div>
        </div>

        <?php if (empty($billets)): ?>
            <div class="ep-vide text-center py-5">
                <i class="fa-solid fa-ticket fa-3x mb-3" style="color:var(--ep-bleu-pale)"></i>
                <h5 style="color:var(--ep-gris)">Aucun billet généré</h5>
                <p style="color:var(--ep-gris)">Créez votre premier événement pour générer des billets.</p>
                <a href="<?= URL_BASE ?>/paiement/formulaire" class="btn ep-btn-principal mt-2">
                    <i class="fa-solid fa-plus"></i> Créer un événement
                </a>
            </div>
        <?php else: ?>

            <?php
            // Si on vient de generer() avec $evenement défini
            if (isset($evenement)):
                $billetsEvenement = $billets;
            ?>
                <div class="ep-carte-formulaire mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div>
                            <h5><?= htmlspecialchars($evenement['nom_evenement']) ?></h5>
                            <small style="color:var(--ep-gris)">
                                <i class="fa-solid fa-calendar"></i>
                                <?= date('d/m/Y', strtotime($evenement['date_evenement'])) ?>
                                à <?= substr($evenement['heure'], 0, 5) ?>
                                — <?= htmlspecialchars($evenement['lieu']) ?>
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="<?= URL_BASE ?>/analytics/index/<?= $evenement['id_evenement'] ?>"
                                class="btn ep-btn-outline btn-sm">
                                <i class="fa-solid fa-chart-bar"></i> Analytics
                            </a>
                            <a href="<?= URL_BASE ?>/billet/scanner" class="btn ep-btn-principal btn-sm">
                                <i class="fa-solid fa-qrcode"></i> Scanner
                            </a>
                        </div>
                    </div>

                    <!-- Statistiques rapides -->
                    <div class="row g-3 mb-4">
                        <?php
                        $nbValides  = count(array_filter($billetsEvenement, fn($b) => $b['statut'] === 'valide'));
                        $nbEnCours  = count(array_filter($billetsEvenement, fn($b) => $b['statut'] === 'en_cours'));
                        $nbUtilises = count(array_filter($billetsEvenement, fn($b) => $b['statut'] === 'utilise'));
                        $nbDistrib  = count(array_filter($billetsEvenement, fn($b) => $b['distribue']));
                        ?>
                        <div class="col-md-3 col-6">
                            <div class="ep-stat-carte ep-stat-bleu">
                                <div class="ep-stat-carte-valeur"><?= count($billetsEvenement) ?></div>
                                <div class="ep-stat-carte-label">Total</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="ep-stat-carte ep-stat-vert">
                                <div class="ep-stat-carte-valeur"><?= $nbValides ?></div>
                                <div class="ep-stat-carte-label">Valides</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="ep-stat-carte ep-stat-orange">
                                <div class="ep-stat-carte-valeur"><?= $nbDistrib ?></div>
                                <div class="ep-stat-carte-label">Distribués</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="ep-stat-carte ep-stat-violet">
                                <div class="ep-stat-carte-valeur"><?= $nbEnCours + $nbUtilises ?></div>
                                <div class="ep-stat-carte-label">Scannés</div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <?php foreach ($billetsEvenement as $billet): ?>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="ep-carte-billet">
                                    <div class="ep-billet-barre <?= str_replace('_', '-', $billet['statut']) ?>"></div>
                                    <div class="ep-billet-corps">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <div class="ep-billet-id">
                                                    #<?= str_pad($billet['id_billet'], 4, '0', STR_PAD_LEFT) ?>
                                                </div>
                                                <span class="ep-statut-badge ep-statut-<?= $billet['statut'] ?>">
                                                    <?= $billet['statut'] ?>
                                                </span>
                                            </div>
                                            <?php if ($billet['distribue']): ?>
                                                <span style="background:#FEE2E2;color:#DC2626;font-size:0.72rem;font-weight:700;padding:0.2rem 0.6rem;border-radius:50px;white-space:nowrap;">
                                                    <i class="fa-solid fa-ban"></i> Déjà distribué
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Nom invité -->
                                        <?php if ($billet['nom_invite']): ?>
                                            <div class="ep-billet-invite-badge mb-2">
                                                <i class="fa-solid fa-user"></i>
                                                <?= htmlspecialchars($billet['nom_invite']) ?>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Formulaire assigner invité -->
                                        <div class="ep-assigner-invite mb-2">
                                            <form action="<?= URL_BASE ?>/billet/assignerInvite/<?= $billet['id_billet'] ?>"
                                                method="POST" class="d-flex gap-1">
                                                <input type="text" name="nom_invite" class="ep-input"
                                                    style="font-size:0.78rem;padding:0.3rem 0.5rem;"
                                                    placeholder="Nom invité"
                                                    value="<?= htmlspecialchars($billet['nom_invite'] ?? '') ?>">
                                                <button type="submit" class="btn ep-btn-principal btn-sm"
                                                    style="padding:0.3rem 0.6rem;font-size:0.75rem;">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <div class="d-flex gap-1 mt-2">
                                            <a href="<?= URL_BASE ?>/billets/<?= $billet['id_billet'] ?>.html"
                                                target="_blank"
                                                class="btn ep-btn-outline btn-sm flex-fill text-center">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <?php if (!$billet['distribue']): ?>
                                                <a href="<?= URL_BASE ?>/billet/distribuer/<?= $billet['id_billet'] ?>"
                                                    class="btn ep-btn-principal btn-sm flex-fill text-center">
                                                    <i class="fa-solid fa-paper-plane"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php else: ?>
                <!-- Vue liste globale par événement -->
                <?php foreach ($parEvenement as $idEvt => $billetsEvt): ?>
                    <?php
                    $nomEvt = $billetsEvt[0]['nom_evenement'] ?? 'Événement #' . $idEvt;
                    $dateEvt = $billetsEvt[0]['date_evenement'] ?? '';
                    ?>
                    <div class="ep-carte-formulaire mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div>
                                <h6><?= htmlspecialchars($nomEvt) ?></h6>
                                <?php if ($dateEvt): ?>
                                    <small style="color:var(--ep-gris)">
                                        <i class="fa-solid fa-calendar"></i>
                                        <?= date('d/m/Y', strtotime($dateEvt)) ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= URL_BASE ?>/analytics/index/<?= $idEvt ?>"
                                    class="btn ep-btn-outline btn-sm">
                                    <i class="fa-solid fa-chart-bar"></i>
                                </a>
                                <span class="ep-compteur-badge"><?= count($billetsEvt) ?> billets</span>
                            </div>
                        </div>

                        <div class="row g-2">
                            <?php foreach ($billetsEvt as $billet): ?>
                                <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                                    <div class="ep-carte-billet">
                                        <div class="ep-billet-barre <?= str_replace('_', '-', $billet['statut']) ?>"></div>
                                        <div class="ep-billet-corps" style="padding:0.75rem;">
                                            <div class="ep-billet-id mb-1">
                                                #<?= str_pad($billet['id_billet'], 4, '0', STR_PAD_LEFT) ?>
                                            </div>
                                            <span class="ep-statut-badge ep-statut-<?= $billet['statut'] ?>" style="font-size:0.7rem;">
                                                <?= $billet['statut'] ?>
                                            </span>
                                            <?php if ($billet['distribue']): ?>
                                                <div style="background:#FEE2E2;color:#DC2626;font-size:0.68rem;font-weight:700;padding:0.15rem 0.5rem;border-radius:50px;margin-top:4px;display:inline-block;">
                                                    <i class="fa-solid fa-ban"></i> Déjà distribué
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($billet['nom_invite']): ?>
                                                <div style="font-size:0.72rem;color:var(--ep-bleu-fonce);margin-top:4px;">
                                                    👤 <?= htmlspecialchars(substr($billet['nom_invite'], 0, 15)) ?>
                                                </div>
                                            <?php endif; ?>
                                            <div class="d-flex gap-1 mt-2">
                                                <a href="<?= URL_BASE ?>/billets/<?= $billet['id_billet'] ?>.html"
                                                    target="_blank" class="btn ep-btn-outline btn-sm" style="padding:0.2rem 0.4rem;font-size:0.72rem;">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <?php if (!$billet['distribue']): ?>
                                                    <a href="<?= URL_BASE ?>/billet/distribuer/<?= $billet['id_billet'] ?>"
                                                        class="btn ep-btn-principal btn-sm" style="padding:0.2rem 0.4rem;font-size:0.72rem;">
                                                        <i class="fa-solid fa-paper-plane"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
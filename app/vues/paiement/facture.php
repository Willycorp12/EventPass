<?php
$titrePage = "Facture " . ($facture['numero_facture'] ?? '');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <!-- Actions -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <a href="<?= URL_BASE ?>/evenement/creer" class="btn ep-btn-principal">
                        <i class="fa-solid fa-arrow-right"></i> Créer mon événement
                    </a>
                    <button onclick="window.print()" class="btn ep-btn-outline">
                        <i class="fa-solid fa-print"></i> Imprimer
                    </button>
                </div>

                <!-- Facture -->
                <div class="ep-facture" id="facture">

                    <!-- En-tête facture -->
                    <div class="ep-facture-entete">
                        <div>
                            <div class="ep-logo-texte mb-1" style="font-size:2rem">
                                <span class="ep-logo-event">Event</span><span class="ep-logo-pass">Pass</span>
                            </div>
                            <p style="color:rgba(255,255,255,0.8);font-size:0.9rem;margin:0">
                                Plateforme de gestion des billets
                            </p>
                        </div>
                        <div class="text-end">
                            <div class="ep-facture-numero">
                                <?= htmlspecialchars($facture['numero_facture']) ?>
                            </div>
                            <p style="color:rgba(255,255,255,0.8);font-size:0.85rem;margin:0">
                                Date : <?= date('d/m/Y', strtotime($facture['date_facture'])) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Corps facture -->
                    <div class="ep-facture-corps">

                        <!-- Infos client -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="ep-facture-section-titre">Facturé à</h6>
                                <p class="mb-1"><strong><?= htmlspecialchars($facture['nom_createur']) ?></strong></p>
                                <p class="mb-1" style="color:var(--ep-gris)">
                                    <?= htmlspecialchars($facture['email']) ?>
                                </p>
                                <?php if (!empty($facture['telephone'])): ?>
                                <p style="color:var(--ep-gris)">
                                    <?= htmlspecialchars($facture['telephone']) ?>
                                </p>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                <h6 class="ep-facture-section-titre">Détails du paiement</h6>
                                <p class="mb-1">
                                    <strong>Transaction :</strong>
                                    <code><?= htmlspecialchars($facture['id_transaction']) ?></code>
                                </p>
                                <p class="mb-1">
                                    <strong>Mode :</strong>
                                    <?= $facture['mode_paiement'] === 'orange_money' ? 'Orange Money' : 'Mobile Money' ?>
                                </p>
                                <p class="mb-1">
                                    <strong>Statut :</strong>
                                    <span class="ep-statut-badge ep-statut-valide">
                                        <i class="fa-solid fa-circle-check"></i> Validé
                                    </span>
                                </p>
                            </div>
                        </div>

                        <!-- Tableau des articles -->
                        <table class="ep-facture-tableau">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-center">Qté</th>
                                    <th class="text-end">P.U.</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $qte = $facture['montant'] / PRIX_BILLET;
                                ?>
                                <tr>
                                    <td>
                                        <strong>Billet d'événement EventPass</strong><br>
                                        <small style="color:var(--ep-gris)">QR code unique sécurisé</small>
                                    </td>
                                    <td class="text-center"><?= $qte ?></td>
                                    <td class="text-end"><?= number_format(PRIX_BILLET, 0, ',', ' ') ?> FCFA</td>
                                    <td class="text-end"><strong><?= number_format($facture['montant'], 0, ',', ' ') ?> FCFA</strong></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="ep-facture-total">
                                    <td colspan="3">Total TTC</td>
                                    <td class="text-end">
                                        <strong><?= number_format($facture['montant'], 0, ',', ' ') ?> FCFA</strong>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>

                        <!-- Note -->
                        <div class="ep-facture-note mt-4">
                            <i class="fa-solid fa-circle-info"></i>
                            Merci d'avoir choisi EventPass. Cette facture fait foi de votre paiement.
                            Conservez-la pour vos archives.
                        </div>
                    </div>

                    <!-- Pied facture -->
                    <div class="ep-facture-pied">
                        <span>EventPass — Cameroun</span>
                        <span>contact@eventpass.cm</span>
                        <span>Généré le <?= date('d/m/Y à H:i') ?></span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
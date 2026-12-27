<?php
$titrePage = 'Réservation confirmée';
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="ep-carte-formulaire text-center">
                    <i class="fa-solid fa-circle-check fa-3x mb-3" style="color:#16A34A"></i>
                    <h3>Réservation confirmée</h3>
                    <p style="color:var(--ep-gris)">
                        Référence : <strong><?= htmlspecialchars($reservation['reference']) ?></strong>
                    </p>
                    <h5><?= htmlspecialchars($reservation['nom_evenement']) ?></h5>
                    <p>
                        <?= date('d/m/Y', strtotime($reservation['date_evenement'])) ?>
                        à <?= substr($reservation['heure'], 0, 5) ?>
                        — <?= htmlspecialchars($reservation['lieu']) ?>
                    </p>

                    <div class="row g-3 mt-3">
                        <?php foreach ($billets as $billet): ?>
                            <div class="col-md-6">
                                <a href="<?= URL_BASE ?>/billets/<?= $billet['id_billet'] ?>.html"
                                    target="_blank" class="btn ep-btn-principal w-100">
                                    <i class="fa-solid fa-ticket"></i>
                                    Voir le billet #<?= str_pad($billet['id_billet'], 4, '0', STR_PAD_LEFT) ?>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="ep-info-billet mt-4">
                        <i class="fa-solid fa-circle-info"></i>
                        Conservez ces liens. Chaque QR code ne peut être utilisé qu'une seule fois.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>

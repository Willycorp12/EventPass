<?php
$titrePage = 'Réserver — ' . $evenement['nom_evenement'];
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';

$formData = $_SESSION['form_reservation'] ?? [];
unset($_SESSION['form_reservation']);
$prix = (int)$evenement['prix_billet'];
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <a href="<?= URL_BASE ?>/evenement/detail/<?= $evenement['id_evenement'] ?>" class="ep-lien-retour mb-4 d-inline-block">
                    <i class="fa-solid fa-arrow-left"></i> Retour à l'événement
                </a>

                <div class="ep-carte-formulaire">
                    <h3><?= htmlspecialchars($evenement['nom_evenement']) ?></h3>
                    <p style="color:var(--ep-gris)">
                        <?= date('d/m/Y', strtotime($evenement['date_evenement'])) ?>
                        à <?= substr($evenement['heure'], 0, 5) ?>
                        — <?= htmlspecialchars($evenement['lieu']) ?>
                    </p>

                    <form action="<?= URL_BASE ?>/reservation/traiter" method="POST" novalidate>
                        <input type="hidden" name="id_evenement" value="<?= $evenement['id_evenement'] ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ep-label" for="nom_client">Nom complet *</label>
                                <input type="text" name="nom_client" id="nom_client" class="ep-input"
                                    value="<?= htmlspecialchars($formData['nom_client'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ep-label" for="email_client">Email *</label>
                                <input type="email" name="email_client" id="email_client" class="ep-input"
                                    value="<?= htmlspecialchars($formData['email_client'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ep-label" for="telephone_client">Téléphone *</label>
                                <input type="tel" name="telephone_client" id="telephone_client" class="ep-input"
                                    value="<?= htmlspecialchars($formData['telephone_client'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ep-label" for="quantite">Nombre de billets *</label>
                                <input type="number" name="quantite" id="quantite" class="ep-input"
                                    value="<?= (int)($formData['quantite'] ?? 1) ?>"
                                    min="1" max="<?= (int)$evenement['nombre_billets'] ?>" required>
                            </div>
                        </div>

                        <?php if ($prix > 0): ?>
                            <div class="ep-champ-groupe mt-4">
                                <label class="ep-label">Mode de paiement *</label>
                                <div class="d-flex gap-3 flex-wrap">
                                    <label><input type="radio" name="mode_paiement" value="orange_money" required> Orange Money</label>
                                    <label><input type="radio" name="mode_paiement" value="mobile_money" required> Mobile Money</label>
                                </div>
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="mode_paiement" value="mobile_money">
                        <?php endif; ?>

                        <div class="ep-totalisateur mt-4">
                            <div class="ep-total-ligne">
                                <span>Prix unitaire</span>
                                <strong><?= number_format($prix, 0, ',', ' ') ?> FCFA</strong>
                            </div>
                            <div class="ep-total-ligne ep-total-final">
                                <span>Total</span>
                                <strong id="totalReservation"><?= number_format($prix, 0, ',', ' ') ?> FCFA</strong>
                            </div>
                        </div>

                        <button type="submit" class="btn ep-btn-principal ep-btn-lg w-100 mt-4">
                            <i class="fa-solid fa-ticket"></i>
                            <?= $prix > 0 ? 'Confirmer et payer' : 'Réserver gratuitement' ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const prixBillet = <?= $prix ?>;
    document.getElementById('quantite')?.addEventListener('input', function() {
        const quantite = Math.max(0, parseInt(this.value || '0', 10));
        document.getElementById('totalReservation').textContent =
            new Intl.NumberFormat('fr-FR').format(prixBillet * quantite) + ' FCFA';
    });
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>

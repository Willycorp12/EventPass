<?php
$titrePage = t('paiement');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <!-- En-tête -->
                <div class="ep-paiement-entete text-center mb-4">
                    <div class="ep-paiement-icone">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <h3 class="mt-3"><?= t('paiement') ?></h3>
                    <p style="color:var(--ep-gris)">
                        Un billet coûte
                        <strong style="color:var(--ep-bleu-vif)"><?= number_format(PRIX_BILLET, 0, ',', ' ') ?> FCFA</strong>.
                        Choisissez le nombre de billets et le mode de paiement.
                    </p>
                </div>

                <div class="ep-carte-formulaire">

                    <!-- Totalisateur dynamique -->
                    <div class="ep-totalisateur mb-4" id="totalisateur">
                        <div class="ep-total-ligne">
                            <span>Nombre de billets</span>
                            <span id="affNombreBillets">1</span>
                        </div>
                        <div class="ep-total-ligne">
                            <span>Prix unitaire</span>
                            <span><?= number_format(PRIX_BILLET, 0, ',', ' ') ?> FCFA</span>
                        </div>
                        <div class="ep-total-ligne ep-total-final">
                            <span><i class="fa-solid fa-coins"></i> Total à payer</span>
                            <span id="affTotalPayer"><?= number_format(PRIX_BILLET, 0, ',', ' ') ?> FCFA</span>
                        </div>
                    </div>

                    <form action="<?= URL_BASE ?>/paiement/traiter"
                        method="POST"
                        id="formuPaiement"
                        novalidate>

                        <!-- Nombre de billets -->
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="nombre_billets">
                                <i class="fa-solid fa-ticket"></i>
                                Nombre de billets <span class="ep-requis">*</span>
                            </label>
                            <div class="ep-compteur-billets">
                                <button type="button" class="ep-compteur-btn" onclick="changerNombre(-1)">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <input type="number" name="nombre_billets" id="nombre_billets"
                                    class="ep-input text-center"
                                    value="1" min="1" max="500"
                                    oninput="calculerTotal()" required>
                                <button type="button" class="ep-compteur-btn" onclick="changerNombre(1)">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Modes de paiement -->
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label">
                                <i class="fa-solid fa-mobile-screen"></i>
                                Mode de paiement <span class="ep-requis">*</span>
                            </label>
                            <div class="ep-modes-paiement">

                                <!-- Orange Money -->
                                <label class="ep-mode-carte" for="orange_money">
                                    <input type="radio" name="mode_paiement" id="orange_money"
                                        value="orange_money" class="ep-mode-radio"
                                        onchange="afficherTelephone('orange_money')" required>
                                    <div class="ep-mode-contenu">
                                        <img src="<?= URL_BASE ?>/public/images/orange money.png"
                                            alt="Orange Money" class="ep-mode-logo"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                        <div class="ep-mode-logo-fallback"
                                            style="display:none;background:#FF6B00;color:#fff;width:48px;height:48px;border-radius:50%;align-items:center;justify-content:center;font-weight:800;font-size:0.8rem;">OM</div>
                                        <span class="ep-mode-nom">Orange Money</span>
                                    </div>
                                    <i class="fa-solid fa-circle-check ep-mode-check"></i>
                                </label>

                                <!-- Mobile Money -->
                                <label class="ep-mode-carte" for="mobile_money">
                                    <input type="radio" name="mode_paiement" id="mobile_money"
                                        value="mobile_money" class="ep-mode-radio"
                                        onchange="afficherTelephone('mobile_money')" required>
                                    <div class="ep-mode-contenu">
                                        <img src="<?= URL_BASE ?>/public/images/mobile money.png"
                                            alt="Mobile Money" class="ep-mode-logo"
                                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                        <div class="ep-mode-logo-fallback"
                                            style="display:none;background:#FFCC00;color:#1A1A2E;width:48px;height:48px;border-radius:50%;align-items:center;justify-content:center;font-weight:800;font-size:0.75rem;">MOMO</div>
                                        <span class="ep-mode-nom">Mobile Money</span>
                                    </div>
                                    <i class="fa-solid fa-circle-check ep-mode-check"></i>
                                </label>
                            </div>
                        </div>

                        <!-- Numéro de téléphone -->
                        <div class="ep-champ-groupe mb-4 d-none" id="champTelephone">
                            <label class="ep-label" for="telephone" id="labelTelephone">
                                <i class="fa-solid fa-phone"></i>
                                Numéro de téléphone <span class="ep-requis">*</span>
                            </label>
                            <input type="tel" name="telephone" id="telephone"
                                class="ep-input" placeholder="+237 6XX XXX XXX">
                            <small style="color:var(--ep-gris)">
                                <i class="fa-solid fa-circle-info"></i>
                                Le montant sera débité sur ce numéro.
                            </small>
                        </div>

                        <button type="submit" class="btn ep-btn-principal w-100 ep-btn-lg" id="btnPayer">
                            <i class="fa-solid fa-lock"></i>
                            Payer <span id="montantBouton"><?= number_format(PRIX_BILLET, 0, ',', ' ') ?> FCFA</span>
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="<?= URL_BASE ?>/public/js/paiement.js"></script>
<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
<?php
$titrePage = t('distribuer') . ' — Billet #' . str_pad($billet['id_billet'], 4, '0', STR_PAD_LEFT);
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
$lienBillet = URL_BASE . '/billets/' . $billet['id_billet'] . '.html';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="ep-page-entete mb-4">
                    <a href="<?= URL_BASE ?>/billet/liste" class="ep-lien-retour">
                        <i class="fa-solid fa-arrow-left"></i> Mes billets
                    </a>
                </div>

                <!-- Aperçu du billet -->
                <div class="ep-billet-apercu mb-4">
                    <div class="ep-billet-apercu-entete">
                        <span class="ep-logo-event" style="color:white;">Event</span><span class="ep-logo-pass" style="color:rgba(255,255,255,0.8);">Pass</span>
                        <span class="ms-auto" style="font-size:0.85rem;opacity:0.8;">
                            Billet #<?= str_pad($billet['id_billet'], 4, '0', STR_PAD_LEFT) ?>
                        </span>
                    </div>
                    <div class="ep-billet-apercu-corps">
                        <div class="ep-billet-apercu-info">
                            <h6 style="color:var(--ep-bleu-fonce);margin-bottom:0.75rem;">
                                <?= htmlspecialchars($billet['nom_evenement']) ?>
                            </h6>
                            <?php if ($billet['nom_invite']): ?>
                                <div class="ep-billet-invite-badge mb-2">
                                    <i class="fa-solid fa-user"></i>
                                    <?= htmlspecialchars($billet['nom_invite']) ?>
                                </div>
                            <?php endif; ?>
                            <div class="ep-billet-apercu-ligne">
                                <i class="fa-solid fa-calendar" style="color:var(--ep-bleu-vif)"></i>
                                <?= date('d/m/Y', strtotime($billet['date_evenement'])) ?>
                            </div>
                            <div class="ep-billet-apercu-ligne">
                                <i class="fa-solid fa-clock" style="color:var(--ep-bleu-vif)"></i>
                                <?= substr($billet['heure'], 0, 5) ?>
                            </div>
                            <div class="ep-billet-apercu-ligne">
                                <i class="fa-solid fa-location-dot" style="color:var(--ep-bleu-vif)"></i>
                                <?= htmlspecialchars($billet['lieu']) ?>
                            </div>
                        </div>
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode($billet['qr_code']) ?>"
                            alt="QR Code" class="ep-qr-miniature"
                            onerror="this.style.display='none'">
                    </div>
                    <!-- Lien du billet -->
                    <div class="ep-lien-billet-zone">
                        <span class="ep-lien-billet-texte" id="lienBilletTexte"><?= $lienBillet ?></span>
                        <button class="ep-copier-btn" onclick="copierLien()">
                            <i class="fa-solid fa-copy"></i> Copier
                        </button>
                    </div>
                </div>

                <!-- Confirmation copie -->
                <div id="confirmationCopie" class="ep-copie-confirmation d-none mb-3">
                    <i class="fa-solid fa-circle-check"></i>
                    Lien copié dans le presse-papiers !
                </div>

                <!-- Méthodes de distribution -->
                <div class="ep-carte-formulaire">
                    <h5 class="mb-4">
                        <i class="fa-solid fa-share-nodes"></i> Choisir la méthode d'envoi
                    </h5>

                    <div class="ep-methodes-distribution">

                        <!-- WhatsApp -->
                        <a href="<?= $methodes['whatsapp'] ?>"
                            target="_blank"
                            class="ep-methode-carte ep-methode-whatsapp"
                            onclick="confirmerDistribution(<?= $billet['id_billet'] ?>)">
                            <div class="ep-methode-icone">
                                <i class="fa-brands fa-whatsapp"></i>
                            </div>
                            <div class="ep-methode-info">
                                <strong>WhatsApp</strong>
                                <small>Envoyer via WhatsApp</small>
                            </div>
                            <i class="fa-solid fa-chevron-right ep-methode-fleche"></i>
                        </a>

                        <!-- Email -->
                        <a href="<?= $methodes['email'] ?>"
                            class="ep-methode-carte ep-methode-email"
                            onclick="confirmerDistribution(<?= $billet['id_billet'] ?>)">
                            <div class="ep-methode-icone">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="ep-methode-info">
                                <strong>Email</strong>
                                <small>Envoyer par email</small>
                            </div>
                            <i class="fa-solid fa-chevron-right ep-methode-fleche"></i>
                        </a>

                        <!-- SMS -->
                        <a href="<?= $methodes['sms'] ?>"
                            class="ep-methode-carte ep-methode-sms"
                            onclick="confirmerDistribution(<?= $billet['id_billet'] ?>)">
                            <div class="ep-methode-icone">
                                <i class="fa-solid fa-comment-sms"></i>
                            </div>
                            <div class="ep-methode-info">
                                <strong>SMS</strong>
                                <small>Envoyer par SMS</small>
                            </div>
                            <i class="fa-solid fa-chevron-right ep-methode-fleche"></i>
                        </a>

                        <!-- Facebook -->
                        <a href="<?= $methodes['facebook'] ?>"
                            target="_blank"
                            class="ep-methode-carte ep-methode-facebook"
                            onclick="confirmerDistribution(<?= $billet['id_billet'] ?>)">
                            <div class="ep-methode-icone">
                                <i class="fa-brands fa-facebook-f"></i>
                            </div>
                            <div class="ep-methode-info">
                                <strong>Facebook</strong>
                                <small>Partager sur Facebook</small>
                            </div>
                            <i class="fa-solid fa-chevron-right ep-methode-fleche"></i>
                        </a>

                        <!-- Lien direct -->
                        <div class="ep-methode-carte ep-methode-lien" onclick="copierLien()">
                            <div class="ep-methode-icone">
                                <i class="fa-solid fa-link"></i>
                            </div>
                            <div class="ep-methode-info">
                                <strong>Copier le lien</strong>
                                <small>Partager le lien direct</small>
                            </div>
                            <i class="fa-solid fa-copy ep-methode-fleche"></i>
                        </div>

                    </div>

                    <!-- Info hors-ligne -->
                    <div class="ep-info-hors-ligne mt-4">
                        <i class="fa-solid fa-circle-info"></i>
                        <div>
                            <strong>Billet accessible hors-ligne</strong>
                            <p>L'invité peut ouvrir son billet sans connexion internet une fois téléchargé.</p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="<?= URL_BASE ?>/billet/liste" class="btn ep-btn-outline">
                        <i class="fa-solid fa-arrow-left"></i> Retour aux billets
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
    function copierLien() {
        const lien = document.getElementById('lienBilletTexte').textContent;
        navigator.clipboard.writeText(lien).then(() => {
            const conf = document.getElementById('confirmationCopie');
            conf.classList.remove('d-none');
            setTimeout(() => conf.classList.add('d-none'), 3000);
        }).catch(() => {
            // Fallback
            const input = document.createElement('input');
            input.value = lien;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            document.getElementById('confirmationCopie').classList.remove('d-none');
            setTimeout(() => document.getElementById('confirmationCopie').classList.add('d-none'), 3000);
        });
    }

    function confirmerDistribution(idBillet) {
        fetch(urlBase + '/billet/confirmerDistribution/' + idBillet, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
        }).catch(console.error);
    }
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
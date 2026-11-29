<?php
$titrePage = t('service_client');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">

        <div class="ep-page-entete mb-5">
            <div>
                <h2><i class="fa-solid fa-headset"></i> <?= t('service_client') ?></h2>
                <p class="ep-page-desc">Contactez notre équipe pour toute question ou problème.</p>
            </div>
        </div>

        <div class="row g-4">

            <!-- Formulaire de contact -->
            <div class="col-lg-5">
                <div class="ep-carte-formulaire">
                    <h5 class="mb-4">
                        <i class="fa-solid fa-paper-plane"></i> <?= t('support_titre') ?>
                    </h5>

                    <form action="<?= URL_BASE ?>/support/envoyer" method="POST" id="formuSupport">

                        <div class="ep-champ-groupe mb-3">
                            <label class="ep-label" for="sujet">
                                <i class="fa-solid fa-tag"></i> <?= t('support_sujet') ?> <span class="ep-requis">*</span>
                            </label>
                            <select name="sujet" id="sujet" class="ep-select" required>
                                <option value="">-- Choisir un sujet --</option>
                                <option value="Problème de paiement">Problème de paiement</option>
                                <option value="Billet non reçu">Billet non reçu</option>
                                <option value="Problème de scan">Problème de scan</option>
                                <option value="Compte bloqué">Compte bloqué</option>
                                <option value="Remboursement">Remboursement</option>
                                <option value="Question générale">Question générale</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>

                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="message">
                                <i class="fa-solid fa-message"></i> <?= t('support_message') ?> <span class="ep-requis">*</span>
                            </label>
                            <textarea name="message" id="message" class="ep-textarea" rows="5"
                                placeholder="Décrivez votre problème en détail..."
                                required maxlength="2000"></textarea>
                            <small class="ep-compteur-chars">
                                <span id="nbCharsSupport">0</span>/2000
                            </small>
                        </div>

                        <button type="submit" class="btn ep-btn-principal w-100">
                            <i class="fa-solid fa-paper-plane"></i> <?= t('support_envoyer') ?>
                        </button>
                    </form>

                    <!-- Infos contact -->
                    <div class="ep-support-contact mt-4">
                        <h6 class="ep-label mb-3">Autres moyens de contact</h6>
                        <div class="ep-support-contact-item">
                            <i class="fa-brands fa-whatsapp" style="color:#25D366"></i>
                            <span>+237 659 38 36 24</span>
                        </div>
                        <div class="ep-support-contact-item">
                            <i class="fa-solid fa-envelope" style="color:var(--ep-bleu-vif)"></i>
                            <span>contact@eventpass.cm</span>
                        </div>
                        <div class="ep-support-contact-item">
                            <i class="fa-solid fa-clock" style="color:var(--ep-bleu-vif)"></i>
                            <span>Lun–Ven : 8h–18h</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mes messages -->
            <div class="col-lg-7">
                <div class="ep-carte-formulaire">
                    <h5 class="mb-4">
                        <i class="fa-solid fa-inbox"></i> Mes messages
                        <span class="ep-compteur-badge"><?= count($mesMessages) ?></span>
                    </h5>

                    <?php if (empty($mesMessages)): ?>
                        <div class="ep-vide text-center py-5">
                            <i class="fa-solid fa-inbox fa-3x mb-3" style="color:var(--ep-bleu-pale)"></i>
                            <p style="color:var(--ep-gris)">Aucun message envoyé pour le moment.</p>
                        </div>
                    <?php else: ?>
                        <div class="ep-liste-messages">
                            <?php foreach ($mesMessages as $msg): ?>
                                <div class="ep-message-item ep-statut-<?= $msg['statut'] ?>">
                                    <div class="ep-message-entete">
                                        <strong><?= htmlspecialchars($msg['sujet']) ?></strong>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="ep-statut-badge ep-statut-<?= $msg['statut'] ?>">
                                                <?= $msg['statut'] ?>
                                            </span>
                                            <small style="color:var(--ep-gris)">
                                                <?= date('d/m/Y à H:i', strtotime($msg['date_envoi'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                    <p class="ep-message-texte"><?= htmlspecialchars($msg['message']) ?></p>

                                    <?php if ($msg['reponse']): ?>
                                        <div class="ep-message-reponse">
                                            <div class="ep-message-reponse-entete">
                                                <i class="fa-solid fa-reply"></i>
                                                <strong><?= t('support_reponse') ?></strong>
                                                <small><?= date('d/m/Y à H:i', strtotime($msg['date_reponse'])) ?></small>
                                            </div>
                                            <p><?= htmlspecialchars($msg['reponse']) ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.getElementById('message').addEventListener('input', function() {
        document.getElementById('nbCharsSupport').textContent = this.value.length;
    });
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
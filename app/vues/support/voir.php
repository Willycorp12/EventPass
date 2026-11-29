<?php
$titrePage = 'Message Support #' . $messageSupport['id_message'];
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <a href="<?= URL_BASE ?>/support/adminListe" class="ep-lien-retour mb-4 d-inline-block">
                    <i class="fa-solid fa-arrow-left"></i> Retour aux messages
                </a>

                <div class="ep-carte-formulaire">
                    <div class="ep-message-entete mb-3">
                        <h5><?= htmlspecialchars($messageSupport['sujet']) ?></h5>
                        <span class="ep-statut-badge ep-statut-<?= $messageSupport['statut'] ?>">
                            <?= $messageSupport['statut'] ?>
                        </span>
                    </div>

                    <div class="ep-message-meta mb-3">
                        <span><i class="fa-solid fa-user"></i> <?= htmlspecialchars($messageSupport['nom_utilisateur']) ?></span>
                        <span><i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($messageSupport['email_utilisateur']) ?></span>
                        <span><i class="fa-solid fa-clock"></i> <?= date('d/m/Y à H:i', strtotime($messageSupport['date_envoi'])) ?></span>
                    </div>

                    <div class="ep-message-corps mb-4">
                        <p><?= nl2br(htmlspecialchars($messageSupport['message'])) ?></p>
                    </div>

                    <?php if ($messageSupport['reponse']): ?>
                        <div class="ep-message-reponse mb-4">
                            <div class="ep-message-reponse-entete">
                                <i class="fa-solid fa-reply"></i>
                                <strong>Réponse envoyée</strong>
                                <small><?= date('d/m/Y à H:i', strtotime($messageSupport['date_reponse'])) ?></small>
                            </div>
                            <p><?= nl2br(htmlspecialchars($messageSupport['reponse'])) ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire de réponse -->
                    <form action="<?= URL_BASE ?>/support/repondre/<?= $messageSupport['id_message'] ?>"
                        method="POST">
                        <div class="ep-champ-groupe mb-3">
                            <label class="ep-label" for="reponse">
                                <i class="fa-solid fa-reply"></i>
                                <?= $messageSupport['reponse'] ? 'Modifier la réponse' : 'Répondre' ?>
                            </label>
                            <textarea name="reponse" id="reponse" class="ep-textarea" rows="5"
                                placeholder="Votre réponse..."><?= htmlspecialchars($messageSupport['reponse'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn ep-btn-principal">
                            <i class="fa-solid fa-paper-plane"></i> Envoyer la réponse
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
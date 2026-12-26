<?php
$titrePage = "Commentaires";
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">

        <!-- En-tête -->
        <div class="ep-page-entete text-center mb-5">
            <span class="ep-section-badge">Communauté EventPass</span>
            <h2 class="mt-2">
                <i class="fa-solid fa-comments"></i>
                Commentaires
                <span class="ep-compteur-badge" id="compteurCommentaires">
                    <?= $nombreCommentaires ?>
                </span>
            </h2>
            <p class="ep-page-desc">
                Partagez votre expérience avec la communauté EventPass.
            </p>
        </div>

        <div class="row g-4">

            <!-- Formulaire (colonne gauche) -->
            <div class="col-lg-5">
                <div class="ep-commentaire-formulaire" style="position:sticky;top:90px;">
                    <h5>
                        <i class="fa-solid fa-pen-to-square"></i>
                        Laissez votre avis
                    </h5>

                    <?php if (!isset($_SESSION['utilisateur'])): ?>
                        <div class="ep-info-connexion">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>
                                Vous devez être
                                <a href="<?= URL_BASE ?>/auth/connexion">connecté</a>
                                pour commenter.
                            </span>
                        </div>
                    <?php endif; ?>

                    <form action="<?= URL_BASE ?>/commentaire/ajouter"
                          method="POST"
                          id="formuCommentaire"
                          <?= !isset($_SESSION['utilisateur'])
                              ? 'onsubmit="return redirecterConnexion(event)"'
                              : '' ?>>

                        <?php if (isset($_SESSION['utilisateur'])): ?>
                            <input type="hidden"
                                   name="id_personne"
                                   value="<?= $_SESSION['utilisateur']['id_personne'] ?>">
                        <?php endif; ?>

                        <!-- Profil de l'utilisateur connecté -->
                        <?php if (isset($_SESSION['utilisateur'])): ?>
                        <div class="ep-profil-commentaire mb-3">
                            <div class="ep-com-avatar" style="width:42px;height:42px">
                                <?= strtoupper(substr($_SESSION['utilisateur']['nom'], 0, 1)) ?>
                            </div>
                            <div>
                                <strong><?= htmlspecialchars($_SESSION['utilisateur']['nom']) ?></strong>
                                <small style="display:block;color:var(--ep-gris)">
                                    <?= htmlspecialchars($_SESSION['utilisateur']['nom_utilisateur'] ?: $_SESSION['utilisateur']['nom']) ?>
                                </small>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="ep-champ mb-3">
                            <textarea name="message"
                                      class="ep-textarea"
                                      rows="5"
                                      id="zoneCommentaire"
                                      placeholder="Partagez votre expérience avec EventPass..."
                                      maxlength="500"
                                      required></textarea>
                            <div class="d-flex justify-content-between mt-1">
                                <small style="color:var(--ep-gris)">
                                    Min. 10 caractères
                                </small>
                                <small class="ep-compteur-chars">
                                    <span id="nbChars">0</span>/500
                                </small>
                            </div>
                        </div>

                        <button type="submit" class="btn ep-btn-principal w-100">
                            <i class="fa-solid fa-paper-plane"></i>
                            Publier mon commentaire
                        </button>

                    </form>

                    <!-- Statistiques rapides -->
                    <div class="ep-com-stats mt-4">
                        <div class="ep-com-stat-item">
                            <i class="fa-solid fa-comments" style="color:var(--ep-bleu-vif)"></i>
                            <div>
                                <strong><?= $nombreCommentaires ?></strong>
                                <small>commentaires</small>
                            </div>
                        </div>
                        <div class="ep-com-stat-item">
                            <i class="fa-solid fa-users" style="color:#16A34A"></i>
                            <div>
                                <strong>Communauté</strong>
                                <small>active</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des commentaires (colonne droite) -->
            <div class="col-lg-7">

                <!-- Barre de tri -->
                <div class="ep-com-barre mb-4">
                    <span style="font-weight:600;color:var(--ep-bleu-fonce)">
                        <i class="fa-solid fa-list"></i>
                        Tous les commentaires
                    </span>
                    <span class="ep-compteur-badge"><?= $nombreCommentaires ?></span>
                </div>

                <?php if (empty($commentaires)): ?>
                    <div class="ep-vide-section text-center py-5">
                        <i class="fa-solid fa-comments fa-4x mb-4"
                           style="color:var(--ep-bleu-pale)"></i>
                        <h5>Aucun commentaire pour l'instant</h5>
                        <p style="color:var(--ep-gris)">
                            Soyez le premier à partager votre expérience !
                        </p>
                    </div>
                <?php else: ?>
                    <div class="ep-liste-commentaires-page" id="listeCommentaires">
                        <?php foreach ($commentaires as $com): ?>
                        <div class="ep-commentaire-item ep-com-page">
                            <!-- Avatar -->
                            <div class="ep-com-avatar">
                                <?= strtoupper(substr($com['nom'] ?? 'U', 0, 1)) ?>
                            </div>

                            <!-- Corps -->
                            <div class="ep-com-corps w-100">
                                <div class="ep-com-entete">
                                    <div>
                                        <strong>
                                            <?= htmlspecialchars($com['nom'] ?? 'Utilisateur') ?>
                                        </strong>
                                        <small class="ms-2" style="color:var(--ep-gris)">
                                            @<?= htmlspecialchars($com['nom_utilisateur'] ?? '') ?>
                                        </small>
                                    </div>
                                    <span class="ep-com-date">
                                        <i class="fa-regular fa-clock"></i>
                                        <?= $this->tempsEcoule($com['date_commentaire']) ?>
                                    </span>
                                </div>
                                <p class="ep-com-message">
                                    <?= nl2br(htmlspecialchars($com['message'])) ?>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Bouton charger plus -->
                    <?php if ($nombreCommentaires > 10): ?>
                    <div class="text-center mt-4">
                        <button class="btn ep-btn-outline" id="btnChargerPlus"
                                onclick="chargerPlus()">
                            <i class="fa-solid fa-arrow-down"></i>
                            Charger plus de commentaires
                        </button>
                    </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
// Compteur de caractères
document.addEventListener('DOMContentLoaded', function () {
    const zone   = document.getElementById('zoneCommentaire');
    const nbChars= document.getElementById('nbChars');
    if (zone && nbChars) {
        zone.addEventListener('input', function () {
            const n           = this.value.length;
            nbChars.textContent = n;
            nbChars.style.color = n > 450 ? '#DC2626' : 'var(--ep-gris)';
        });
    }
});

// Charger plus (scroll infini simple)
let pageActuelle = 1;
function chargerPlus() {
    pageActuelle++;
    fetch('<?= URL_BASE ?>/commentaire/charger?page=' + pageActuelle)
        .then(r => r.json())
        .then(data => {
            if (data.commentaires && data.commentaires.length > 0) {
                const liste = document.getElementById('listeCommentaires');
                data.commentaires.forEach(function (com) {
                    const div = document.createElement('div');
                    div.className = 'ep-commentaire-item ep-com-page';
                    div.innerHTML = `
                        <div class="ep-com-avatar">${com.initiale}</div>
                        <div class="ep-com-corps w-100">
                            <div class="ep-com-entete">
                                <strong>${com.nom}</strong>
                                <span class="ep-com-date">
                                    <i class="fa-regular fa-clock"></i> ${com.date}
                                </span>
                            </div>
                            <p class="ep-com-message">${com.message}</p>
                        </div>
                    `;
                    liste.appendChild(div);
                });
                if (!data.plus) {
                    document.getElementById('btnChargerPlus').remove();
                }
            }
        })
        .catch(function () {
            document.getElementById('btnChargerPlus').textContent =
                'Impossible de charger plus de commentaires.';
        });
}
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
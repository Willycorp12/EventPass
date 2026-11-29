<?php
$titrePage = "Envoyer une notification";
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="ep-page-entete text-center mb-4">
                    <h2><i class="fa-solid fa-bell"></i> Notifications</h2>
                    <p class="ep-page-desc">Envoyez un message à tous vos invités.</p>
                </div>

                <div class="ep-carte-formulaire">
                    <form action="<?= URL_BASE ?>/notification/traiter"
                          method="POST" novalidate>

                        <!-- Choix de l'événement -->
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="id_evenement">
                                <i class="fa-solid fa-calendar-star"></i>
                                Événement <span class="ep-requis">*</span>
                            </label>
                            <select name="id_evenement" id="id_evenement"
                                    class="ep-select" required>
                                <option value="">-- Choisir un événement --</option>
                                <?php foreach ($evenements as $evt): ?>
                                <option value="<?= $evt['id_evenement'] ?>">
                                    <?= htmlspecialchars($evt['nom_evenement']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Message -->
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="message">
                                <i class="fa-solid fa-message"></i>
                                Message <span class="ep-requis">*</span>
                            </label>
                            <textarea name="message"
                                      id="message"
                                      class="ep-textarea"
                                      rows="5"
                                      placeholder="Ex : Rappel ! Notre événement a lieu demain à 18h au Palais des Congrès."
                                      maxlength="500"
                                      required></textarea>
                            <small style="color:var(--ep-gris)">
                                <span id="nbCharsNotif">0</span>/500 caractères
                            </small>
                        </div>

                        <button type="submit" class="btn ep-btn-principal w-100 ep-btn-lg">
                            <i class="fa-solid fa-paper-plane"></i>
                            Envoyer la notification
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('message').addEventListener('input', function() {
    document.getElementById('nbCharsNotif').textContent = this.value.length;
});
</script>
<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
<?php
$titrePage = t('creer_evenement');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';

$nomOrganisateur = $_SESSION['utilisateur']['nom'] ?? '';
?>

<section class="ep-section-page">
    <div class="container">

        <div class="ep-page-entete mb-5">
            <div class="ep-page-entete-info">
                <span class="ep-section-badge">
                    <i class="fa-solid fa-circle-check" style="color:#16A34A"></i>
                    Création gratuite
                </span>
                <h2 class="mt-2"><?= t('creer_evenement') ?></h2>
                <p class="ep-page-desc">Remplissez les informations de votre événement.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="ep-carte-formulaire">

                    <form action="<?= URL_BASE ?>/evenement/traiterCreation"
                        method="POST"
                        enctype="multipart/form-data"
                        id="formuEvenement"
                        novalidate>

                        <!-- Nom de l'événement -->
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="nom_evenement">
                                <i class="fa-solid fa-calendar-star"></i>
                                Nom de l'événement <span class="ep-requis">*</span>
                            </label>
                            <input type="text" name="nom_evenement" id="nom_evenement"
                                class="ep-input ep-input-lg"
                                placeholder="Ex : Mariage de Jean et Marie" required>
                        </div>

                        <!-- Nom de l'organisateur -->
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="nom_organisateur">
                                <i class="fa-solid fa-user-tie"></i>
                                Nom de l'organisateur <span class="ep-requis">*</span>
                            </label>
                            <input type="text" name="nom_organisateur" id="nom_organisateur"
                                class="ep-input"
                                placeholder="Votre nom complet tel qu'il apparaîtra sur les billets"
                                value="<?= htmlspecialchars($nomOrganisateur) ?>"
                                required>
                            <small style="color:var(--ep-gris);margin-top:4px;display:block;">
                                <i class="fa-solid fa-circle-info"></i>
                                Ce nom apparaîtra sur chaque billet : <em>"Organisé par [votre nom]"</em>
                            </small>
                        </div>

                        <!-- Description -->
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label" for="description">
                                <i class="fa-solid fa-align-left"></i> Description
                            </label>
                            <textarea name="description" id="description" class="ep-textarea" rows="3"
                                placeholder="Décrivez votre événement..."></textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="lieu">
                                        <i class="fa-solid fa-location-dot"></i> Lieu <span class="ep-requis">*</span>
                                    </label>
                                    <input type="text" name="lieu" id="lieu" class="ep-input"
                                        placeholder="Palais des Congrès, Yaoundé" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="date_evenement">
                                        <i class="fa-solid fa-calendar"></i> Date <span class="ep-requis">*</span>
                                    </label>
                                    <input type="date" name="date_evenement" id="date_evenement"
                                        class="ep-input" min="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="heure">
                                        <i class="fa-solid fa-clock"></i> Heure <span class="ep-requis">*</span>
                                    </label>
                                    <input type="time" name="heure" id="heure" class="ep-input" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ep-champ-groupe">
                                    <label class="ep-label" for="nombre_billets">
                                        <i class="fa-solid fa-ticket"></i> Nombre de billets <span class="ep-requis">*</span>
                                    </label>
                                    <input type="number" name="nombre_billets" id="nombre_billets"
                                        class="ep-input" value="100" min="1" max="100000" required>
                                </div>
                            </div>

                            <div class="ep-champ-groupe mb-4">
                                <label class="ep-label" for="prix_billet">
                                    <i class="fa-solid fa-coins"></i> Prix du billet (FCFA)
                                </label>
                                <input type="number" name="prix_billet" id="prix_billet"
                                    class="ep-input" value="0" min="0" max="100000000" required>
                                <small style="color:var(--ep-gris);margin-top:4px;display:block;">
                                    Mettez 0 pour créer un événement gratuit.
                                </small>
                            </div>
                        </div>

                        <!-- Image événement -->
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label">
                                <i class="fa-solid fa-image"></i>
                                Image pour le billet
                                <span class="ep-badge-optionnel">Optionnel</span>
                            </label>
                            <div class="ep-upload-zone" id="zoneUpload">
                                <input type="file" name="image_evenement" id="image_evenement"
                                    accept="image/*" class="ep-upload-input"
                                    onchange="previsualiserImage(this)">
                                <div class="ep-upload-contenu" id="contenuUpload">
                                    <i class="fa-solid fa-cloud-arrow-up fa-2x mb-2" style="color:var(--ep-bleu-clair)"></i>
                                    <p class="mb-1">Glissez une image ici ou <strong>cliquez pour parcourir</strong></p>
                                    <small style="color:var(--ep-gris)">JPG, PNG, WEBP — Max 2 Mo</small>
                                </div>
                                <img id="previsualisation" src="" alt="" class="ep-previsualisation d-none">
                            </div>
                        </div>

                        <input type="hidden" name="template" value="standard">
                        <input type="hidden" name="couleur_fond" value="#0066FF">
                        <input type="hidden" name="couleur_texte" value="#FFFFFF">
                        <input type="hidden" name="police" value="Syne">

                        <button type="submit" class="btn ep-btn-principal ep-btn-lg w-100">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            Créer l'événement
                        </button>

                    </form>
                </div>
            </div>

            <!-- Résumé -->
            <div class="col-lg-4">
                <div class="ep-carte-resume sticky-top" style="top:90px;">
                    <h6 class="ep-resume-titre">
                        <i class="fa-solid fa-receipt"></i> Résumé
                    </h6>
                    <ul class="ep-resume-liste">
                        <li><span>Création</span><strong>Gratuite</strong></li>
                        <li><span>Billets</span><strong>Après réservation</strong></li>
                        <li class="ep-resume-total">
                            <span>Capacité</span>
                            <strong id="resumeCapacite">100</strong>
                        </li>
                    </ul>
                    <div class="ep-info-billet mt-3">
                        <i class="fa-solid fa-circle-info"></i>
                        Un QR code unique est créé automatiquement pour chaque billet vendu.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function previsualiserImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const prev = document.getElementById('previsualisation');
                prev.src = e.target.result;
                prev.classList.remove('d-none');
                document.getElementById('contenuUpload').style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.getElementById('nombre_billets')?.addEventListener('input', function() {
        document.getElementById('resumeCapacite').textContent = this.value || '0';
    });
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
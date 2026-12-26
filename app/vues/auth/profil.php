<?php
$titrePage = 'Compléter votre profil';
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-auth-section">
    <div class="container">
        <div class="row justify-content-center py-5">
            <div class="col-lg-6 col-md-8">
                <div class="ep-carte-auth">
                    <h4 class="ep-auth-titre">
                        <i class="fa-solid fa-id-card"></i> Complétez votre profil
                    </h4>
                    <p style="color:var(--ep-gris)">Dernière étape avant la création de votre compte.</p>

                    <form action="<?= URL_BASE ?>/auth/traiterProfil" method="POST" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ep-label" for="prenom">Prénom *</label>
                                <input type="text" name="prenom" id="prenom" class="ep-input" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ep-label" for="nom">Nom *</label>
                                <input type="text" name="nom" id="nom" class="ep-input" required>
                            </div>
                            <div class="col-12">
                                <label class="ep-label" for="tranche_age">Tranche d’âge *</label>
                                <select name="tranche_age" id="tranche_age" class="ep-input" required>
                                    <option value="">Choisissez votre tranche d’âge</option>
                                    <option value="18-24">18–24 ans</option>
                                    <option value="25-34">25–34 ans</option>
                                    <option value="35-44">35–44 ans</option>
                                    <option value="45-54">45–54 ans</option>
                                    <option value="55+">55 ans et plus</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn ep-btn-principal ep-btn-lg w-100 mt-4">
                            <i class="fa-solid fa-check"></i> Créer mon compte
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>

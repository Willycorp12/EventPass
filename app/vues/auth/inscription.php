<?php
$titrePage = t('inscription');
$formData = $_SESSION['form_inscription'] ?? [];
unset($_SESSION['form_inscription']);
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-auth-section">
    <div class="container">
        <div class="row justify-content-center py-5">
            <div class="col-lg-6 col-md-8">
                <div class="text-center mb-4">
                    <a href="<?= URL_BASE ?>" class="ep-logo-texte">
                        <span class="ep-logo-event">Event</span><span class="ep-logo-pass">Pass</span>
                    </a>
                    <p class="ep-auth-sous-titre mt-2">Créez votre compte en deux étapes</p>
                </div>

                <div class="ep-carte-auth">
                    <h4 class="ep-auth-titre">
                        <i class="fa-solid fa-user-plus"></i> Inscription
                    </h4>

                    <form action="<?= URL_BASE ?>/auth/traiterInscription" method="POST" novalidate>
                        <div class="ep-champ-groupe mb-4">
                            <label class="ep-label">Choisissez votre méthode *</label>
                            <div class="d-flex gap-4 flex-wrap">
                                <label>
                                    <input type="radio" name="methode" value="email"
                                        <?= (($formData['methode'] ?? 'email') === 'email') ? 'checked' : '' ?>>
                                    Email
                                </label>
                                <label>
                                    <input type="radio" name="methode" value="telephone"
                                        <?= (($formData['methode'] ?? '') === 'telephone') ? 'checked' : '' ?>>
                                    Téléphone
                                </label>
                            </div>
                        </div>

                        <div class="ep-champ-groupe mb-3" id="champEmail">
                            <label class="ep-label" for="email">
                                <i class="fa-solid fa-envelope"></i> Email *
                            </label>
                            <input type="email" name="email" id="email" class="ep-input"
                                value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
                                placeholder="vous@example.com" autocomplete="email">
                        </div>

                        <div class="ep-champ-groupe mb-3 d-none" id="champTelephone">
                            <label class="ep-label" for="telephone">
                                <i class="fa-solid fa-phone"></i> Téléphone *
                            </label>
                            <input type="tel" name="telephone" id="telephone" class="ep-input"
                                value="<?= htmlspecialchars($formData['telephone'] ?? '') ?>"
                                placeholder="+237 6XX XXX XXX" autocomplete="tel">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ep-label" for="mot_de_passe">
                                    <i class="fa-solid fa-lock"></i> Mot de passe *
                                </label>
                                <input type="password" name="mot_de_passe" id="mot_de_passe"
                                    class="ep-input" minlength="8" required autocomplete="new-password">
                            </div>
                            <div class="col-md-6">
                                <label class="ep-label" for="confirmation_mot_de_passe">
                                    <i class="fa-solid fa-lock-open"></i> Confirmation *
                                </label>
                                <input type="password" name="confirmation_mot_de_passe"
                                    id="confirmation_mot_de_passe" class="ep-input"
                                    minlength="8" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="ep-cgu-bloc mt-4">
                            <label class="ep-cgu-label">
                                <input type="checkbox" name="cgu_acceptee" required>
                                <span>
                                    J’accepte les
                                    <a href="<?= URL_BASE ?>/legal/cgu" target="_blank">conditions d’utilisation</a>
                                    et la
                                    <a href="<?= URL_BASE ?>/legal/politique" target="_blank">politique de confidentialité</a>.
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="btn ep-btn-principal ep-btn-lg w-100 mt-3">
                            <i class="fa-solid fa-arrow-right"></i> Continuer
                        </button>
                    </form>

                    <p class="text-center ep-auth-bas mt-4">
                        Déjà un compte ?
                        <a href="<?= URL_BASE ?>/auth/connexion" class="ep-lien-auth">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const radiosMethode = document.querySelectorAll('input[name="methode"]');
    function afficherMethode() {
        const methode = document.querySelector('input[name="methode"]:checked')?.value || 'email';
        document.getElementById('champEmail').classList.toggle('d-none', methode !== 'email');
        document.getElementById('champTelephone').classList.toggle('d-none', methode !== 'telephone');
        document.getElementById('email').required = methode === 'email';
        document.getElementById('telephone').required = methode === 'telephone';
    }
    radiosMethode.forEach(radio => radio.addEventListener('change', afficherMethode));
    afficherMethode();
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>

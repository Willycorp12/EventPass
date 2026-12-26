<?php
$titrePage = 'Validation email';
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-auth-section">
    <div class="container">
        <div class="row justify-content-center py-5">
            <div class="col-lg-6 col-md-8">
                <div class="ep-carte-auth text-center">
                    <i class="fa-solid fa-envelope-circle-check fa-3x mb-3" style="color:#0066FF"></i>
                    <h3>Vérifiez votre email</h3>
                    <p style="color:var(--ep-gris)">
                        Un lien de validation a été envoyé à votre adresse email.
                        Cliquez dessus pour continuer la création de votre compte.
                    </p>
                    <div class="ep-info-billet mt-4">
                        <i class="fa-solid fa-circle-info"></i>
                        Le lien expire après une heure.
                    </div>
                    <a href="<?= URL_BASE ?>/auth/renvoyerValidation" class="btn ep-btn-outline mt-4">
                        <i class="fa-solid fa-paper-plane"></i> Renvoyer l'email
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>

<?php
$titrePage = t('cgu_titre');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="ep-carte-formulaire ep-legal-page">
                    <h1 class="ep-legal-titre">
                        <i class="fa-solid fa-file-contract"></i>
                        <?= t('cgu_titre') ?>
                    </h1>
                    <p class="ep-legal-date">Dernière mise à jour : <?= date('d/m/Y') ?></p>

                    <div class="ep-legal-contenu">

                        <h2>1. Acceptation des conditions</h2>
                        <p>En vous inscrivant sur EventPass, vous acceptez pleinement et sans réserve les présentes Conditions Générales d'Utilisation (CGU). Si vous n'acceptez pas ces conditions, vous ne pouvez pas utiliser nos services.</p>

                        <h2>2. Description du service</h2>
                        <p>EventPass est une plateforme de gestion de billets d'invitation numérique permettant de :</p>
                        <ul>
                            <li>Créer et gérer des événements</li>
                            <li>Générer des billets numériques avec QR code unique</li>
                            <li>Distribuer les billets par voie numérique</li>
                            <li>Scanner et valider les billets à l'entrée des événements</li>
                            <li>Obtenir des rapports et analytics sur la présence</li>
                        </ul>

                        <h2>3. Inscription et compte</h2>
                        <p>Pour utiliser EventPass, vous devez :</p>
                        <ul>
                            <li>Fournir une adresse email valide ou un numéro de téléphone</li>
                            <li>Fournir des informations exactes et complètes</li>
                            <li>Maintenir la confidentialité de votre mot de passe</li>
                            <li>Être responsable de toutes les activités effectuées depuis votre compte</li>
                            <li>Avoir au moins 18 ans ou être accompagné d'un tuteur légal</li>
                        </ul>

                        <h2>4. Tarification et paiement</h2>
                        <p>Le prix d'un billet EventPass est de <strong>1 000 FCFA</strong> par billet. Ce tarif inclut :</p>
                        <ul>
                            <li>La génération du billet avec QR code unique et sécurisé</li>
                            <li>La possibilité de distribuer le billet par tous moyens numériques</li>
                            <li>L'accès au scanner QR code</li>
                            <li>La génération d'une facture électronique</li>
                        </ul>
                        <p>Les paiements sont acceptés via Orange Money et Mobile Money (MTN). Tout paiement effectué est définitif sauf en cas d'erreur technique avérée.</p>

                        <h2>5. Billets et validité</h2>
                        <ul>
                            <li>Chaque billet est unique et ne peut être utilisé qu'une seule fois</li>
                            <li>Les billets non distribués et non scannés restent valides même en cas d'annulation d'événement</li>
                            <li>EventPass n'est pas responsable de la perte ou du vol de billets après distribution</li>
                            <li>La falsification de billets est strictement interdite et passible de poursuites</li>
                        </ul>

                        <h2>6. Obligations de l'utilisateur</h2>
                        <p>Vous vous engagez à :</p>
                        <ul>
                            <li>Utiliser EventPass uniquement à des fins légales</li>
                            <li>Ne pas tenter de contourner les systèmes de sécurité</li>
                            <li>Ne pas créer de faux événements ou billets frauduleux</li>
                            <li>Respecter les droits des autres utilisateurs</li>
                            <li>Ne pas utiliser la plateforme pour des activités illégales</li>
                        </ul>

                        <h2>7. Responsabilité</h2>
                        <p>EventPass s'efforce de maintenir la plateforme disponible 24h/24, 7j/7, mais ne peut garantir une disponibilité sans interruption. EventPass ne peut être tenu responsable :</p>
                        <ul>
                            <li>Des interruptions de service dues à des maintenances ou incidents techniques</li>
                            <li>Des pertes de données dues à des événements hors de notre contrôle</li>
                            <li>Des litiges entre organisateurs et invités</li>
                        </ul>

                        <h2>8. Propriété intellectuelle</h2>
                        <p>Tous les éléments de la plateforme EventPass (logo, design, code, textes) sont protégés par les droits de propriété intellectuelle. Toute reproduction sans autorisation est interdite.</p>

                        <h2>9. Résiliation</h2>
                        <p>EventPass se réserve le droit de suspendre ou supprimer tout compte en cas de violation des présentes CGU, sans préavis ni remboursement.</p>

                        <h2>10. Droit applicable</h2>
                        <p>Les présentes CGU sont régies par le droit camerounais. Tout litige sera soumis aux tribunaux compétents de Yaoundé, Cameroun.</p>

                        <h2>11. Contact</h2>
                        <p>Pour toute question relative aux CGU : contact@eventpass.cm</p>

                    </div>

                    <div class="ep-legal-actions mt-4">
                        <a href="<?= URL_BASE ?>/legal/politique" class="btn ep-btn-outline">
                            <i class="fa-solid fa-shield-halved"></i> Politique de confidentialité
                        </a>
                        <a href="<?= URL_BASE ?>" class="btn ep-btn-principal">
                            <i class="fa-solid fa-house"></i> Retour à l'accueil
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
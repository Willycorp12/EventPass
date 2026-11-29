<?php
$titrePage = t('politique_titre');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="ep-carte-formulaire ep-legal-page">
                    <h1 class="ep-legal-titre">
                        <i class="fa-solid fa-shield-halved"></i>
                        <?= t('politique_titre') ?>
                    </h1>
                    <p class="ep-legal-date">Dernière mise à jour : <?= date('d/m/Y') ?></p>

                    <div class="ep-legal-contenu">

                        <h2>1. Introduction</h2>
                        <p>EventPass ("nous", "notre", "nos") s'engage à protéger la vie privée de ses utilisateurs. Cette politique de confidentialité explique comment nous collectons, utilisons et protégeons vos informations personnelles lorsque vous utilisez notre plateforme de gestion de billets d'invitation.</p>

                        <h2>2. Données collectées</h2>
                        <p>Nous collectons les informations suivantes :</p>
                        <ul>
                            <li><strong>Informations d'identification :</strong> nom complet, adresse email Gmail, nom d'utilisateur, numéro de téléphone</li>
                            <li><strong>Données de paiement :</strong> mode de paiement, montant, numéro de transaction (nous ne stockons pas les données bancaires complètes)</li>
                            <li><strong>Données d'événements :</strong> nom, lieu, date, heure, images téléchargées</li>
                            <li><strong>Données de billets :</strong> QR codes générés, statut de scan, nom des invités</li>
                            <li><strong>Données de navigation :</strong> adresse IP, type de navigateur, pages visitées</li>
                        </ul>

                        <h2>3. Utilisation des données</h2>
                        <p>Vos données sont utilisées pour :</p>
                        <ul>
                            <li>Créer et gérer votre compte EventPass</li>
                            <li>Traiter vos paiements et générer vos factures</li>
                            <li>Générer et distribuer vos billets d'invitation</li>
                            <li>Vous envoyer des notifications relatives à vos événements</li>
                            <li>Améliorer nos services et l'expérience utilisateur</li>
                            <li>Répondre à vos demandes de support</li>
                        </ul>

                        <h2>4. Partage des données</h2>
                        <p>Nous ne vendons, ne louons et ne partageons pas vos données personnelles avec des tiers, sauf dans les cas suivants :</p>
                        <ul>
                            <li>Avec votre consentement explicite</li>
                            <li>Pour respecter une obligation légale</li>
                            <li>Pour protéger nos droits légaux</li>
                        </ul>

                        <h2>5. Sécurité des données</h2>
                        <p>Nous mettons en œuvre des mesures de sécurité appropriées pour protéger vos données :</p>
                        <ul>
                            <li>Chiffrement des mots de passe avec bcrypt</li>
                            <li>QR codes cryptés avec SHA-256</li>
                            <li>Connexions sécurisées (HTTPS recommandé)</li>
                            <li>Accès restreint aux données selon les rôles</li>
                        </ul>

                        <h2>6. Conservation des données</h2>
                        <p>Vos données sont conservées aussi longtemps que votre compte est actif. Vous pouvez demander la suppression de votre compte et de vos données en contactant notre support.</p>

                        <h2>7. Vos droits</h2>
                        <p>Conformément aux lois applicables, vous disposez des droits suivants :</p>
                        <ul>
                            <li>Droit d'accès à vos données personnelles</li>
                            <li>Droit de rectification des données inexactes</li>
                            <li>Droit à l'effacement ("droit à l'oubli")</li>
                            <li>Droit à la portabilité des données</li>
                            <li>Droit d'opposition au traitement</li>
                        </ul>

                        <h2>8. Cookies</h2>
                        <p>EventPass utilise des cookies de session pour maintenir votre connexion et améliorer votre expérience. Ces cookies sont supprimés à la fermeture de votre navigateur.</p>

                        <h2>9. Contact</h2>
                        <p>Pour toute question relative à cette politique de confidentialité, contactez-nous :</p>
                        <ul>
                            <li>Email : contact@eventpass.cm</li>
                            <li>WhatsApp : +237 659 38 36 24</li>
                            <li>Adresse : Yaoundé, Cameroun</li>
                        </ul>

                    </div>

                    <div class="ep-legal-actions mt-4">
                        <a href="<?= URL_BASE ?>/legal/cgu" class="btn ep-btn-outline">
                            <i class="fa-solid fa-file-contract"></i> Voir les CGU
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
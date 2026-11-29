<?php
// ============================================================
// EVENTPASS — Contrôleur Paiement (simulation)
// Fichier : app/controleurs/ControleurPaiement.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Paiement.php';
require_once CHEMIN_RACINE . '/app/modeles/Facture.php';
require_once CHEMIN_RACINE . '/app/modeles/Personne.php';
require_once CHEMIN_RACINE . '/app/modeles/CreateurEvenement.php';

class ControleurPaiement
{
    // -------------------------------------------------------
    // Formulaire de paiement
    // -------------------------------------------------------
    public function formulaire(): void
    {
        $this->exigerConnexion();
        require_once CHEMIN_RACINE . '/app/vues/paiement/formulaire.php';
    }

    // -------------------------------------------------------
    // Traitement du paiement (simulation)
    // -------------------------------------------------------
    public function traiter(): void
    {
        $this->exigerConnexion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('paiement/formulaire');
        }

        $nombreBillets = (int)($_POST['nombre_billets'] ?? 0);
        $modePaiement  = $_POST['mode_paiement'] ?? '';
        $telephone     = trim($_POST['telephone'] ?? '');

        if ($nombreBillets <= 0) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Le nombre de billets doit être supérieur à zéro.'];
            $this->rediriger('paiement/formulaire');
        }

        if (!in_array($modePaiement, ['orange_money', 'mobile_money'])) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Veuillez sélectionner un mode de paiement valide.'];
            $this->rediriger('paiement/formulaire');
        }

        if (empty($telephone)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Veuillez saisir le numéro de téléphone pour le paiement.'];
            $this->rediriger('paiement/formulaire');
        }

        $montantTotal = $nombreBillets * PRIX_BILLET;
        $idPersonne   = $_SESSION['utilisateur']['id_personne'];

        // Vérifier ou créer le créateur
        $modeleCreateur = new CreateurEvenement();
        $createur       = $modeleCreateur->obtenirParPersonne($idPersonne);

        if (!$createur) {
            $idCreateur = $modeleCreateur->creer($idPersonne);
            $modelePersonne = new Personne();
            $modelePersonne->mettreAJourRole($idPersonne, 'createur');
            $_SESSION['utilisateur']['role'] = 'createur';
        } else {
            $idCreateur = $createur['id_createur'];
            $_SESSION['utilisateur']['role'] = 'createur';
        }

        $_SESSION['createur'] = ['id_createur' => $idCreateur];

        // Simulation de paiement
        $idTransaction = 'TXN-' . strtoupper(uniqid());
        $datePaiement  = date('Y-m-d');
        $heurePaiement = date('H:i:s');

        $modelePaiement = new Paiement();
        $idPaiement     = $modelePaiement->creer([
            'id_createur'    => $idCreateur,
            'id_transaction' => $idTransaction,
            'montant'        => $montantTotal,
            'mode_paiement'  => $modePaiement,
            'statut'         => 'valide',
            'date_paiement'  => $datePaiement,
            'heure'          => $heurePaiement,
        ]);

        if (!$idPaiement) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Erreur lors du traitement du paiement.'];
            $this->rediriger('paiement/formulaire');
        }

        // Génération de la facture
        $modeleFacture = new Facture();
        $numeroFacture = $modeleFacture->genererNumero();
        $idFacture     = $modeleFacture->creer([
            'numero_facture' => $numeroFacture,
            'id_paiement'    => $idPaiement,
            'montant'        => $montantTotal,
            'date_facture'   => $datePaiement,
        ]);

        $_SESSION['paiement_valide'] = true;
        $_SESSION['nombre_billets']  = $nombreBillets;
        $_SESSION['montant_paye']    = $montantTotal;
        $_SESSION['id_paiement']     = $idPaiement;
        $_SESSION['numero_facture']  = $numeroFacture;

        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Paiement effectué avec succès ! Facture : ' . $numeroFacture];
        $this->rediriger('paiement/facture/' . $idFacture);
    }

    // -------------------------------------------------------
    // Afficher la facture
    // -------------------------------------------------------
    public function facture(int $idFacture = 0): void
    {
        $this->exigerConnexion();

        $modeleFacture = new Facture();
        $facture       = $modeleFacture->obtenirParId($idFacture);

        if (!$facture) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Facture introuvable.'];
            $this->rediriger('accueil');
        }

        require_once CHEMIN_RACINE . '/app/vues/paiement/facture.php';
    }

    private function exigerConnexion(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Connectez-vous pour accéder au paiement.'];
            $this->rediriger('auth/connexion');
        }
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

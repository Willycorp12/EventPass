<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Tableau de bord Créateur
// Fichier : app/controleurs/ControleurCreateur.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';
require_once CHEMIN_RACINE . '/app/modeles/Billet.php';
require_once CHEMIN_RACINE . '/app/modeles/Paiement.php';
require_once CHEMIN_RACINE . '/app/modeles/Notification.php';
require_once CHEMIN_RACINE . '/app/modeles/CreateurEvenement.php';

class ControleurCreateur
{

    // -------------------------------------------------------
    // Tableau de bord créateur
    // -------------------------------------------------------
    public function index(): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $idPersonne = $_SESSION['utilisateur']['id_personne'];

        // Récupérer l'id_createur depuis la BD si pas en session
        if (empty($_SESSION['createur']['id_createur'])) {
            $modeleCreateur = new CreateurEvenement();
            $createur       = $modeleCreateur->obtenirParPersonne($idPersonne);
            if ($createur) {
                $_SESSION['createur'] = ['id_createur' => $createur['id_createur']];
            }
        }

        $idCreateur = $_SESSION['createur']['id_createur'] ?? null;

        $modeleEvenement    = new Evenement();
        $modeleBillet       = new Billet();
        $modelePaiement     = new Paiement();
        $modeleNotification = new Notification();

        $evenements           = $idCreateur ? $modeleEvenement->obtenirParCreateur($idCreateur) : [];
        $totalEvenements      = count($evenements);
        $totalBillets         = $idCreateur ? $modeleBillet->compterParCreateur($idCreateur) : 0;
        $totalBilletsUtilises = $idCreateur ? $modeleBillet->compterUtilisesParCreateur($idCreateur) : 0;
        $totalPaiements       = $idCreateur ? $modelePaiement->totalParCreateur($idCreateur) : 0;
        $notifications        = $modeleNotification->obtenirParPersonne($idPersonne, 5);
        $nbNotificationsNlues = $modeleNotification->compterNonLues($idPersonne);
        $prochainEvenement    = $idCreateur ? $modeleEvenement->obtenirProchain($idCreateur) : null;

        require_once CHEMIN_RACINE . '/app/vues/createur/tableau_de_bord.php';
    }

    private function exigerConnexion(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            $this->rediriger('auth/connexion');
        }
    }

    private function exigerRole(array $roles): void
    {
        if (!in_array($_SESSION['utilisateur']['role'] ?? '', $roles)) {
            $this->rediriger('accueil');
        }
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

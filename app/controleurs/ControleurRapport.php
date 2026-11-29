<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Rapport (redirige vers Analytics)
// Fichier : app/controleurs/ControleurRapport.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';
require_once CHEMIN_RACINE . '/app/modeles/Billet.php';

class ControleurRapport
{

    // -------------------------------------------------------
    // Rapport d'un événement (redirige vers analytics v2)
    // -------------------------------------------------------
    public function index(int $idEvenement = 0): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        if ($idEvenement > 0) {
            // Rediriger vers la page analytics v2
            $this->rediriger('analytics/index/' . $idEvenement);
        }

        $modeleEvenement = new Evenement();
        $modeleBillet    = new Billet();

        $evenement = $modeleEvenement->obtenirParId($idEvenement);

        if (!$evenement) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Événement introuvable.'];
            $this->rediriger('createur/index');
        }

        $totalBillets    = $evenement['nombre_billets'];
        $billetsUtilises = $modeleBillet->compterParStatut($idEvenement, 'utilise')
            + $modeleBillet->compterParStatut($idEvenement, 'en_cours');
        $billetsRestants = $totalBillets - $billetsUtilises;
        $tauxPresence    = $totalBillets > 0
            ? round(($billetsUtilises / $totalBillets) * 100, 1)
            : 0;

        $rapport = [
            'evenement'        => $evenement,
            'total_billets'    => $totalBillets,
            'billets_utilises' => $billetsUtilises,
            'billets_restants' => $billetsRestants,
            'taux_presence'    => $tauxPresence,
        ];

        $dateEvenement = strtotime($evenement['date_evenement']);
        if ($dateEvenement < strtotime('today')) {
            $modeleBillet->cloturerEvenement($idEvenement);
        }

        require_once CHEMIN_RACINE . '/app/vues/rapport/index.php';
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

<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Analytics
// Fichier : app/controleurs/ControleurAnalytics.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';
require_once CHEMIN_RACINE . '/app/modeles/Billet.php';
require_once CHEMIN_RACINE . '/app/modeles/Paiement.php';

class ControleurAnalytics
{

    // -------------------------------------------------------
    // Page analytics d'un événement
    // -------------------------------------------------------
    public function index(int $idEvenement = 0): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $modeleEvenement = new Evenement();
        $modeleBillet    = new Billet();

        $evenement = $modeleEvenement->obtenirParId($idEvenement);
        if (!$evenement) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Événement introuvable.'];
            $this->rediriger('createur/index');
        }

        // Statistiques billets
        $totalBillets   = $modeleBillet->compterParEvenement($idEvenement);
        $billetsValides = $modeleBillet->compterParStatut($idEvenement, 'valide');
        $billetsEnCours = $modeleBillet->compterParStatut($idEvenement, 'en_cours');
        $billetsUtilises = $modeleBillet->compterParStatut($idEvenement, 'utilise');
        $billetsPresents = $billetsEnCours + $billetsUtilises;
        $tauxPresence   = $totalBillets > 0 ? round(($billetsPresents / $totalBillets) * 100, 1) : 0;

        // Présents (liste)
        $presents       = $modeleBillet->obtenirPresents($idEvenement);

        // Stats par heure
        $statsHeure     = $modeleBillet->statsParHeure($idEvenement);

        // Tous les billets
        $tousBillets    = $modeleBillet->obtenirParEvenement($idEvenement);

        require_once CHEMIN_RACINE . '/app/vues/analytics/index.php';
    }

    // -------------------------------------------------------
    // API JSON temps réel
    // -------------------------------------------------------
    public function tempsReel(int $idEvenement = 0): void
    {
        $this->exigerConnexion();
        header('Content-Type: application/json');

        $modeleBillet    = new Billet();
        $billetsEnCours  = $modeleBillet->compterParStatut($idEvenement, 'en_cours');
        $billetsUtilises = $modeleBillet->compterParStatut($idEvenement, 'utilise');
        $total           = $modeleBillet->compterParEvenement($idEvenement);
        $presents        = $modeleBillet->obtenirPresents($idEvenement);

        echo json_encode([
            'presents'  => $billetsEnCours + $billetsUtilises,
            'total'     => $total,
            'taux'      => $total > 0 ? round((($billetsEnCours + $billetsUtilises) / $total) * 100, 1) : 0,
            'liste'     => array_map(fn($b) => [
                'nom'       => $b['nom_invite'] ?? 'Invité #' . $b['id_billet'],
                'date_scan' => $b['date_scan'] ? date('H:i:s', strtotime($b['date_scan'])) : '',
            ], $presents),
        ]);
        exit;
    }

    // -------------------------------------------------------
    // Export CSV des présents
    // -------------------------------------------------------
    public function exporterCsv(int $idEvenement = 0): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $modeleEvenement = new Evenement();
        $modeleBillet    = new Billet();

        $evenement = $modeleEvenement->obtenirParId($idEvenement);
        $presents  = $modeleBillet->obtenirPresents($idEvenement);

        $nomFichier = 'presents_' . ($evenement['nom_evenement'] ?? 'evenement') . '_' . date('Ymd') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $nomFichier . '"');

        $sortie = fopen('php://output', 'w');
        fprintf($sortie, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

        fputcsv($sortie, ['ID Billet', 'Nom Invité', 'Email', 'Statut', 'Date Scan'], ';');

        foreach ($presents as $billet) {
            fputcsv($sortie, [
                $billet['id_billet'],
                $billet['nom_invite'] ?? '',
                $billet['email_invite'] ?? '',
                $billet['statut'],
                $billet['date_scan'] ?? '',
            ], ';');
        }

        fclose($sortie);
        exit;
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

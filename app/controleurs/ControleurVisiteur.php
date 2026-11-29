<?php
// ============================================================
// EVENTPASS — Contrôleur Visiteur
// Fichier : app/controleurs/ControleurVisiteur.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';
require_once CHEMIN_RACINE . '/app/modeles/Commentaire.php';

class ControleurVisiteur {

    // -------------------------------------------------------
    // Accueil visiteur (lecture seule)
    // -------------------------------------------------------
    public function index(): void {
        $modeleEvenement    = new Evenement();
        $modeleCommentaire  = new Commentaire();

        $evenements         = $modeleEvenement->obtenirTous();
        $commentaires       = $modeleCommentaire->obtenirTous();
        $nombreCommentaires = $modeleCommentaire->compter();

        require_once CHEMIN_RACINE . '/app/vues/accueil/index.php';
    }

    // -------------------------------------------------------
    // Toute action concrète → redirection vers inscription
    // -------------------------------------------------------
    public function action(): void {
        $_SESSION['message_flash'] = [
            'type'  => 'info',
            'texte' => 'Veuillez vous inscrire ou vous connecter pour effectuer cette action.'
        ];
        $this->rediriger('auth/inscription');
    }

    // -------------------------------------------------------
    // Redirection
    // -------------------------------------------------------
    private function rediriger(string $url): void {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}
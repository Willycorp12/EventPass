<?php
// ============================================================
// EVENTPASS — Contrôleur Commentaire
// Fichier : app/controleurs/ControleurCommentaire.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Commentaire.php';

class ControleurCommentaire {

    // -------------------------------------------------------
    // Afficher la section commentaires
    // -------------------------------------------------------
    public function index(): void {
        $modeleCommentaire  = new Commentaire();
        $commentaires       = $modeleCommentaire->obtenirTous();
        $nombreCommentaires = $modeleCommentaire->compter();

        require_once CHEMIN_RACINE . '/app/vues/commentaire/index.php';
    }

    // -------------------------------------------------------
    // Ajouter un commentaire (POST)
    // -------------------------------------------------------
    public function ajouter(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('accueil');
        }

        // Rediriger le visiteur non connecté vers l'inscription
        if (!isset($_SESSION['utilisateur'])) {
            $_SESSION['message_flash'] = [
                'type'  => 'info',
                'texte' => 'Vous devez être connecté pour laisser un commentaire.'
            ];
            $this->rediriger('auth/connexion');
        }

        $message    = trim($_POST['message'] ?? '');
        $idPersonne = (int)($_SESSION['utilisateur']['id_personne'] ?? 0);

        if (empty($message)) {
            $_SESSION['message_flash'] = [
                'type'  => 'erreur',
                'texte' => 'Le commentaire ne peut pas être vide.'
            ];
            $this->rediriger('accueil');
        }

        if (strlen($message) > 500) {
            $_SESSION['message_flash'] = [
                'type'  => 'erreur',
                'texte' => 'Le commentaire ne doit pas dépasser 500 caractères.'
            ];
            $this->rediriger('accueil');
        }

        $modeleCommentaire = new Commentaire();
        $resultat          = $modeleCommentaire->ajouter($idPersonne, $message);

        if ($resultat) {
            $_SESSION['message_flash'] = [
                'type'  => 'succes',
                'texte' => 'Votre commentaire a été publié avec succès !'
            ];
        } else {
            $_SESSION['message_flash'] = [
                'type'  => 'erreur',
                'texte' => 'Erreur lors de la publication du commentaire.'
            ];
        }

        $this->rediriger('accueil');
    }

    // -------------------------------------------------------
    // Redirection
    // -------------------------------------------------------
    private function rediriger(string $url): void {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }

    // -------------------------------------------------------
// Charger plus de commentaires (AJAX)
// -------------------------------------------------------
public function charger(): void {
    header('Content-Type: application/json');
    $page     = max(1, (int)($_GET['page'] ?? 1));
    $limite   = 10;
    $decalage = ($page - 1) * $limite;

    $modeleCommentaire = new Commentaire();
    $commentaires      = $modeleCommentaire->obtenirPage($limite, $decalage);
    $total             = $modeleCommentaire->compter();

    $resultats = array_map(function ($com) {
        return [
            'initiale' => strtoupper(substr($com['nom'] ?? 'U', 0, 1)),
            'nom'      => htmlspecialchars($com['nom'] ?? 'Utilisateur'),
            'message'  => htmlspecialchars($com['message']),
            'date'     => $this->tempsEcoule($com['date_commentaire']),
        ];
    }, $commentaires);

    echo json_encode([
        'commentaires' => $resultats,
        'plus'         => ($decalage + $limite) < $total,
    ]);
    exit;
}

// -------------------------------------------------------
// Temps écoulé depuis une date
// -------------------------------------------------------
public function tempsEcoule(string $date): string {
    $secondes = time() - strtotime($date);
    return match(true) {
        $secondes < 60     => 'à l\'instant',
        $secondes < 3600   => floor($secondes / 60)    . ' min',
        $secondes < 86400  => floor($secondes / 3600)  . ' h',
        $secondes < 604800 => floor($secondes / 86400) . ' j',
        default            => date('d/m/Y', strtotime($date)),
    };
}
}
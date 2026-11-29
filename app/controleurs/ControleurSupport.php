<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Service Client
// Fichier : app/controleurs/ControleurSupport.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/MessageSupport.php';

class ControleurSupport
{

    // -------------------------------------------------------
    // Page de contact support (utilisateur)
    // -------------------------------------------------------
    public function index(): void
    {
        $this->exigerConnexion();

        $idPersonne     = $_SESSION['utilisateur']['id_personne'];
        $modeleSupport  = new MessageSupport();
        $mesMessages    = $modeleSupport->obtenirParPersonne($idPersonne);

        require_once CHEMIN_RACINE . '/app/vues/support/index.php';
    }

    // -------------------------------------------------------
    // Envoyer un message de support
    // -------------------------------------------------------
    public function envoyer(): void
    {
        $this->exigerConnexion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('support/index');
        }

        $sujet   = trim($_POST['sujet'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (empty($sujet) || empty($message)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Veuillez remplir tous les champs.'];
            $this->rediriger('support/index');
        }

        $modeleSupport = new MessageSupport();
        $resultat      = $modeleSupport->creer([
            'id_personne' => $_SESSION['utilisateur']['id_personne'],
            'sujet'       => $sujet,
            'message'     => $message,
        ]);

        if ($resultat) {
            $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Votre message a été envoyé. Nous vous répondrons dans les plus brefs délais.'];
        } else {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Erreur lors de l\'envoi du message.'];
        }

        $this->rediriger('support/index');
    }

    // -------------------------------------------------------
    // Admin : liste des messages support
    // -------------------------------------------------------
    public function adminListe(): void
    {
        $this->exigerAdmin();

        $modeleSupport = new MessageSupport();
        $messages      = $modeleSupport->obtenirTous();

        require_once CHEMIN_RACINE . '/app/vues/support/admin_liste.php';
    }

    // -------------------------------------------------------
    // Admin : répondre à un message
    // -------------------------------------------------------
    public function repondre(int $idMessage): void
    {
        $this->exigerAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('support/adminListe');
        }

        $reponse       = trim($_POST['reponse'] ?? '');
        $modeleSupport = new MessageSupport();

        if (!empty($reponse)) {
            $modeleSupport->repondre($idMessage, $reponse);
            $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Réponse envoyée avec succès.'];
        }

        $this->rediriger('support/adminListe');
    }

    // -------------------------------------------------------
    // Admin : voir un message
    // -------------------------------------------------------
    public function voir(int $idMessage): void
    {
        $this->exigerAdmin();

        $modeleSupport = new MessageSupport();
        $messageSupport = $modeleSupport->obtenirParId($idMessage);

        if (!$messageSupport) {
            $this->rediriger('support/adminListe');
        }

        require_once CHEMIN_RACINE . '/app/vues/support/voir.php';
    }

    private function exigerConnexion(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            $this->rediriger('auth/connexion');
        }
    }

    private function exigerAdmin(): void
    {
        if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'admin') {
            $this->rediriger('accueil');
        }
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

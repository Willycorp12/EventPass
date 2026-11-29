<?php
// ============================================================
// EVENTPASS — Contrôleur Notification
// Fichier : app/controleurs/ControleurNotification.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Notification.php';
require_once CHEMIN_RACINE . '/app/modeles/Billet.php';
require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';

class ControleurNotification {

    // -------------------------------------------------------
    // Page d'envoi de notifications
    // -------------------------------------------------------
    public function envoyer(): void {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $idCreateur      = $_SESSION['createur']['id_createur'] ?? null;
        $modeleEvenement = new Evenement();
        $evenements      = $modeleEvenement->obtenirParCreateur($idCreateur);

        require_once CHEMIN_RACINE . '/app/vues/notification/envoyer.php';
    }

    // -------------------------------------------------------
    // Traitement envoi de notification (POST)
    // -------------------------------------------------------
public function traiter(): void {
    $this->exigerConnexion();
    $this->exigerRole(['createur', 'admin']);

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->rediriger('notification/envoyer');
    }

    require_once CHEMIN_RACINE . '/app/helpers/MailHelper.php';

    $idEvenement = (int)($_POST['id_evenement'] ?? 0);
    $message     = trim($_POST['message'] ?? '');

    if (empty($message) || $idEvenement <= 0) {
        $_SESSION['message_flash'] = [
            'type'  => 'erreur',
            'texte' => 'Message ou événement manquant.'
        ];
        $this->rediriger('notification/envoyer');
    }

    // Récupérer l'événement
    $modeleEvenement = new Evenement();
    $evenement       = $modeleEvenement->obtenirParId($idEvenement);

    // Récupérer les billets distribués de cet événement
    $modeleBillet = new Billet();
    $billets      = $modeleBillet->obtenirParEvenement($idEvenement);

    $modeleNotification = new Notification();
    $nbEnvois           = 0;
    $nbEmails           = 0;

    foreach ($billets as $billet) {
        // Notification interne si id_personne existe
        if (!empty($billet['id_personne'])) {
            $modeleNotification->creer([
                'id_personne' => $billet['id_personne'],
                'message'     => $message,
            ]);
            $nbEnvois++;
        }

        // Envoi email si email_invite existe
        if (!empty($billet['email_invite'])) {
            $lienBillet = URL_BASE . '/billets/' . $billet['id_billet'] . '.html';
            $envoye = MailHelper::envoyerNotification(
                $billet['email_invite'],
                $billet['nom_invite'] ?? 'Invité',
                $evenement['nom_evenement'],
                $message,
                $lienBillet
            );
            if ($envoye) $nbEmails++;
        }
    }

    // Notification au créateur
    $modeleNotification->creer([
        'id_personne' => $_SESSION['utilisateur']['id_personne'],
        'message'     => 'Notification envoyée à ' . $nbEnvois . ' invité(s). Emails envoyés : ' . $nbEmails,
    ]);

    $_SESSION['message_flash'] = [
        'type'  => 'succes',
        'texte' => 'Notification envoyée ! ' . $nbEmails . ' email(s) expédié(s).'
    ];

    $this->rediriger('createur/index');
}

    // -------------------------------------------------------
    // Marquer une notification comme lue (AJAX)
    // -------------------------------------------------------
    public function marquerLue(): void {
        $this->exigerConnexion();
        header('Content-Type: application/json');

        $donnees        = json_decode(file_get_contents('php://input'), true);
        $idNotification = (int)($donnees['id_notification'] ?? 0);

        if ($idNotification <= 0) {
            echo json_encode(['succes' => false]);
            exit;
        }

        $modeleNotification = new Notification();
        $resultat = $modeleNotification->marquerLue($idNotification);

        echo json_encode(['succes' => $resultat]);
        exit;
    }

    // -------------------------------------------------------
    // Méthodes de sécurité
    // -------------------------------------------------------
    private function exigerConnexion(): void {
        if (!isset($_SESSION['utilisateur'])) {
            $this->rediriger('auth/connexion');
        }
    }

    private function exigerRole(array $roles): void {
        if (!in_array($_SESSION['utilisateur']['role'] ?? '', $roles)) {
            $this->rediriger('accueil');
        }
    }

    private function rediriger(string $url): void {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}
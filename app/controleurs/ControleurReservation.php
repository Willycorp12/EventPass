<?php

require_once CHEMIN_RACINE . '/app/modeles/Reservation.php';
require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';
require_once CHEMIN_RACINE . '/app/modeles/Billet.php';
require_once CHEMIN_RACINE . '/app/controleurs/ControleurBillet.php';

class ControleurReservation
{
    public function creer(int $idEvenement): void
    {
        $modeleEvenement = new Evenement();
        $evenement = $modeleEvenement->obtenirParId($idEvenement);

        if (!$evenement || $evenement['statut'] !== 'actif' || (int)$evenement['nombre_billets'] <= 0) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Cet événement n’accepte plus de réservations.'];
            $this->rediriger('accueil');
        }

        require_once CHEMIN_RACINE . '/app/vues/reservation/creer.php';
    }

    public function traiter(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('accueil');
        }

        $idEvenement = (int)($_POST['id_evenement'] ?? 0);
        $nomClient = trim($_POST['nom_client'] ?? '');
        $emailClient = trim($_POST['email_client'] ?? '');
        $telephoneClient = trim($_POST['telephone_client'] ?? '');
        $quantite = (int)($_POST['quantite'] ?? 0);
        $modePaiement = $_POST['mode_paiement'] ?? 'mobile_money';

        $_SESSION['form_reservation'] = [
            'nom_client'       => $nomClient,
            'email_client'     => $emailClient,
            'telephone_client' => $telephoneClient,
            'quantite'         => $quantite,
        ];

        $modeleEvenement = new Evenement();
        $evenement = $modeleEvenement->obtenirParId($idEvenement);

        if (!$evenement || $evenement['statut'] !== 'actif') {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Événement introuvable ou fermé.'];
            $this->rediriger('accueil');
        }

        if ($nomClient === '' || $emailClient === '' || $telephoneClient === '' || $quantite <= 0) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Veuillez remplir tous les champs.'];
            $this->rediriger('reservation/creer/' . $idEvenement);
        }

        if (!filter_var($emailClient, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Adresse email invalide.'];
            $this->rediriger('reservation/creer/' . $idEvenement);
        }

        if ($quantite > (int)$evenement['nombre_billets']) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'La quantité demandée dépasse les billets disponibles.'];
            $this->rediriger('reservation/creer/' . $idEvenement);
        }

        if ((int)$evenement['prix_billet'] > 0 && !in_array($modePaiement, ['orange_money', 'mobile_money'], true)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Veuillez choisir un mode de paiement.'];
            $this->rediriger('reservation/creer/' . $idEvenement);
        }

        $modeleReservation = new Reservation();
        $resultat = $modeleReservation->creerAvecPaiement([
            'id_evenement'     => $idEvenement,
            'nom_client'       => $nomClient,
            'email_client'     => $emailClient,
            'telephone_client' => $telephoneClient,
            'quantite'         => $quantite,
            'mode_paiement'    => $modePaiement,
        ]);

        if (!$resultat) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'La réservation n’a pas pu être confirmée. Réessayez.'];
            $this->rediriger('reservation/creer/' . $idEvenement);
        }

        unset($_SESSION['form_reservation']);

        $modeleBillet = new Billet();
        $billets = $modeleBillet->genererPourReservation(
            (int)$resultat['id_reservation'],
            $quantite,
            $evenement,
            $nomClient,
            $emailClient
        );

        if (count($billets) !== $quantite) {
            error_log('Erreur génération billets pour réservation ' . $resultat['reference']);
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Réservation confirmée, mais certains billets n’ont pas été générés. Contactez le support.'];
        } else {
            $controleurBillet = new ControleurBillet();
            foreach ($billets as $billet) {
                $controleurBillet->genererFichierHTMLBillet($billet, $evenement);
            }
            $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Réservation confirmée. Vos billets sont prêts.'];
        }

        $this->rediriger('reservation/confirmation/' . $resultat['reference']);
    }

    public function confirmation(string $reference): void
    {
        $modeleReservation = new Reservation();
        $reservation = $modeleReservation->obtenirParReference($reference);

        if (!$reservation) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Réservation introuvable.'];
            $this->rediriger('accueil');
        }

        $modeleBillet = new Billet();
        $billets = $modeleBillet->obtenirParReservation((int)$reservation['id_reservation']);

        require_once CHEMIN_RACINE . '/app/vues/reservation/confirmation.php';
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

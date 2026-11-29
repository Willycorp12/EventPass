<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Administrateur
// Fichier : app/controleurs/ControleurAdmin.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Personne.php';
require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';
require_once CHEMIN_RACINE . '/app/modeles/Billet.php';
require_once CHEMIN_RACINE . '/app/modeles/Paiement.php';
require_once CHEMIN_RACINE . '/app/modeles/MessageSupport.php';

class ControleurAdmin
{

    public function index(): void
    {
        $this->exigerAdmin();

        $modelePersonne  = new Personne();
        $modeleEvenement = new Evenement();
        $modeleBillet    = new Billet();
        $modelePaiement  = new Paiement();
        $modeleSupport   = new MessageSupport();

        $stats = [
            'total_utilisateurs'  => $modelePersonne->compter(),
            'total_evenements'    => $modeleEvenement->compterTous(),
            'total_billets'       => $modeleBillet->compterTous(),
            'total_paiements'     => $modelePaiement->totalGlobal(),
            'total_createurs'     => $modelePersonne->compterParRole('createur'),
            'total_agents'        => $modelePersonne->compterParRole('agent_securite'),
            'messages_ouverts'    => $modeleSupport->compterOuverts(),
        ];

        $utilisateurs = $modelePersonne->obtenirTous();
        $evenements   = $modeleEvenement->obtenirTous();
        $resultats    = [];

        require_once CHEMIN_RACINE . '/app/vues/admin/tableau_de_bord.php';
    }

    public function rechercher(): void
    {
        $this->exigerAdmin();

        $terme           = trim($_GET['q'] ?? '');
        $typeRecherche   = $_GET['type'] ?? 'utilisateur';
        $modelePersonne  = new Personne();
        $modeleEvenement = new Evenement();
        $modeleBillet    = new Billet();
        $modelePaiement  = new Paiement();
        $modeleSupport   = new MessageSupport();

        $stats = [
            'total_utilisateurs'  => $modelePersonne->compter(),
            'total_evenements'    => $modeleEvenement->compterTous(),
            'total_billets'       => $modeleBillet->compterTous(),
            'total_paiements'     => $modelePaiement->totalGlobal(),
            'total_createurs'     => $modelePersonne->compterParRole('createur'),
            'total_agents'        => $modelePersonne->compterParRole('agent_securite'),
            'messages_ouverts'    => $modeleSupport->compterOuverts(),
        ];

        $utilisateurs = $modelePersonne->obtenirTous();
        $evenements   = $modeleEvenement->obtenirTous();
        $resultats    = [];

        if (!empty($terme)) {
            $resultats = $typeRecherche === 'evenement'
                ? $modeleEvenement->rechercher($terme)
                : $modelePersonne->rechercher($terme);
        }

        require_once CHEMIN_RACINE . '/app/vues/admin/tableau_de_bord.php';
    }

    public function ajouterUtilisateur(): void
    {
        $this->exigerAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('admin/index');
        }

        $email = trim($_POST['email'] ?? '');
        if (!estGmail($email)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Seules les adresses Gmail sont acceptées.'];
            $this->rediriger('admin/index');
        }

        $modelePersonne = new Personne();
        $idPersonne     = $modelePersonne->creer([
            'nom'             => trim($_POST['nom'] ?? ''),
            'email'           => $email,
            'nom_utilisateur' => trim($_POST['nom_utilisateur'] ?? ''),
            'mot_de_passe'    => password_hash($_POST['mot_de_passe'] ?? 'Pass@1234', PASSWORD_BCRYPT),
            'telephone'       => trim($_POST['telephone'] ?? ''),
            'role'            => $_POST['role'] ?? 'visiteur',
            'cgu_acceptee'    => 1,
        ]);

        $_SESSION['message_flash'] = $idPersonne
            ? ['type' => 'succes', 'texte' => 'Utilisateur ajouté avec succès.']
            : ['type' => 'erreur', 'texte' => 'Erreur lors de l\'ajout.'];

        $this->rediriger('admin/index');
    }

    public function modifierUtilisateur(int $idPersonne): void
    {
        $this->exigerAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('admin/index');
        }

        $modelePersonne = new Personne();
        $resultat       = $modelePersonne->mettreAJour($idPersonne, [
            'nom'             => trim($_POST['nom'] ?? ''),
            'email'           => trim($_POST['email'] ?? ''),
            'nom_utilisateur' => trim($_POST['nom_utilisateur'] ?? ''),
            'telephone'       => trim($_POST['telephone'] ?? ''),
            'role'            => $_POST['role'] ?? 'visiteur',
        ]);

        $_SESSION['message_flash'] = $resultat
            ? ['type' => 'succes', 'texte' => 'Utilisateur modifié avec succès.']
            : ['type' => 'erreur', 'texte' => 'Erreur lors de la modification.'];

        $this->rediriger('admin/index');
    }

    public function supprimerUtilisateur(int $idPersonne): void
    {
        $this->exigerAdmin();

        if ($idPersonne === (int)$_SESSION['utilisateur']['id_personne']) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Vous ne pouvez pas supprimer votre propre compte.'];
            $this->rediriger('admin/index');
        }

        $modelePersonne = new Personne();
        $modelePersonne->supprimer($idPersonne);

        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Utilisateur supprimé avec succès.'];
        $this->rediriger('admin/index');
    }

    public function supprimerEvenement(int $idEvenement): void
    {
        $this->exigerAdmin();

        $modeleEvenement = new Evenement();
        $modeleEvenement->supprimer($idEvenement);

        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Événement supprimé avec succès.'];
        $this->rediriger('admin/index');
    }

    // Gestion des messages support depuis l'admin
    public function messagesSupport(): void
    {
        $this->exigerAdmin();
        $this->rediriger('support/adminListe');
    }

    private function exigerAdmin(): void
    {
        if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'admin') {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Accès réservé aux administrateurs.'];
            $this->rediriger('accueil');
        }
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

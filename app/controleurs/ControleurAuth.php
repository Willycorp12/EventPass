<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Authentification
// Fichier : app/controleurs/ControleurAuth.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Personne.php';
require_once CHEMIN_RACINE . '/app/modeles/CreateurEvenement.php';

class ControleurAuth
{
    // -------------------------------------------------------
    // Afficher le formulaire de connexion
    // -------------------------------------------------------
    public function connexion(): void
    {
        if (isset($_SESSION['utilisateur'])) {
            $this->rediriger('accueil');
        }
        require_once CHEMIN_RACINE . '/app/vues/auth/connexion.php';
    }

    // -------------------------------------------------------
    // Traitement de la connexion (POST)
    // -------------------------------------------------------
    public function traiterConnexion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('auth/connexion');
        }

        $email      = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Adresse email invalide.'];
            $this->rediriger('auth/connexion');
        }

        if (!estGmail($email)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Seules les adresses Gmail (@gmail.com) sont acceptées.'];
            $this->rediriger('auth/connexion');
        }

        $modelePersonne = new Personne();
        $utilisateur    = $modelePersonne->trouverParEmail($email);

        if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Email ou mot de passe incorrect.'];
            $this->rediriger('auth/connexion');
        }

        // Création de la session
        $_SESSION['utilisateur'] = [
            'id_personne'     => $utilisateur['id_personne'],
            'nom'             => $utilisateur['nom'],
            'email'           => $utilisateur['email'],
            'nom_utilisateur' => $utilisateur['nom_utilisateur'],
            'role'            => $utilisateur['role'],
        ];

        // Charger id_createur si créateur
        if (in_array($utilisateur['role'], ['createur', 'admin'])) {
            $modeleCreateur = new CreateurEvenement();
            $createur       = $modeleCreateur->obtenirParPersonne($utilisateur['id_personne']);
            if ($createur) {
                $_SESSION['createur'] = ['id_createur' => $createur['id_createur']];
            }
        }

        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Bienvenue, ' . htmlspecialchars($utilisateur['nom']) . ' !'];

        match ($utilisateur['role']) {
            'admin'          => $this->rediriger('admin/index'),
            'createur'       => $this->rediriger('createur/index'),
            'agent_securite' => $this->rediriger('billet/scanner'),
            default          => $this->rediriger('accueil'),
        };
    }

    // -------------------------------------------------------
    // Afficher le formulaire d'inscription
    // -------------------------------------------------------
    public function inscription(): void
    {
        if (isset($_SESSION['utilisateur'])) {
            $this->rediriger('accueil');
        }
        require_once CHEMIN_RACINE . '/app/vues/auth/inscription.php';
    }

    // -------------------------------------------------------
    // Traitement de l'inscription (POST)
    // -------------------------------------------------------
    public function traiterInscription(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('auth/inscription');
        }

        $nom            = trim($_POST['nom'] ?? '');
        $email          = trim($_POST['email'] ?? '');
        $nomUtilisateur = trim($_POST['nom_utilisateur'] ?? '');
        $telephone      = trim($_POST['telephone'] ?? '');
        $motDePasse     = $_POST['mot_de_passe'] ?? '';
        $confirmation   = $_POST['confirmation_mot_de_passe'] ?? '';
        $cguAcceptee    = isset($_POST['cgu_acceptee']) ? 1 : 0;

        // Sauvegarder les données saisies pour les réafficher en cas d'erreur
        $_SESSION['form_inscription'] = [
            'nom'            => $nom,
            'email'          => $email,
            'nom_utilisateur' => $nomUtilisateur,
            'telephone'      => $telephone,
        ];

        // Validation CGU
        if (!$cguAcceptee) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Vous devez accepter les conditions d\'utilisation et la politique de confidentialité.'];
            $this->rediriger('auth/inscription');
        }

        if (empty($nom) || empty($email) || empty($nomUtilisateur) || empty($motDePasse)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Tous les champs obligatoires doivent être remplis.'];
            $this->rediriger('auth/inscription');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Adresse email invalide.'];
            $this->rediriger('auth/inscription');
        }

        if (!estGmail($email)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Seules les adresses Gmail (@gmail.com) sont acceptées sur EventPass.'];
            $this->rediriger('auth/inscription');
        }

        if (strlen($motDePasse) < 6) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Le mot de passe doit contenir au moins 6 caractères.'];
            $this->rediriger('auth/inscription');
        }

        if ($motDePasse !== $confirmation) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Les mots de passe ne correspondent pas.'];
            $this->rediriger('auth/inscription');
        }

        $modelePersonne = new Personne();

        if ($modelePersonne->emailExiste($email)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Cette adresse email est déjà utilisée.'];
            $this->rediriger('auth/inscription');
        }

        if ($modelePersonne->nomUtilisateurExiste($nomUtilisateur)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Ce nom d\'utilisateur est déjà pris.'];
            $this->rediriger('auth/inscription');
        }

        $motDePasseHache = password_hash($motDePasse, PASSWORD_BCRYPT);

        $idPersonne = $modelePersonne->creer([
            'nom'             => $nom,
            'email'           => $email,
            'nom_utilisateur' => $nomUtilisateur,
            'mot_de_passe'    => $motDePasseHache,
            'telephone'       => $telephone,
            'role'            => 'visiteur',
            'cgu_acceptee'    => $cguAcceptee,
        ]);

        if (!$idPersonne) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Erreur lors de l\'inscription. Veuillez réessayer.'];
            $this->rediriger('auth/inscription');
        }

        // Succès : nettoyer les données du formulaire
        unset($_SESSION['form_inscription']);

        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.'];
        $this->rediriger('auth/connexion');
    }

    // -------------------------------------------------------
    // Déconnexion
    // -------------------------------------------------------
    public function deconnexion(): void
    {
        session_destroy();
        session_start();
        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Vous avez été déconnecté avec succès.'];
        $this->rediriger('accueil');
    }

    // -------------------------------------------------------
    // Changer la langue
    // -------------------------------------------------------
    public function changerLangue(): void
    {
        $langue = $_GET['langue'] ?? 'fr';
        if (in_array($langue, ['fr', 'en'])) {
            $_SESSION['langue'] = $langue;
        }
        $retour = $_SERVER['HTTP_REFERER'] ?? URL_BASE;
        header('Location: ' . $retour);
        exit;
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

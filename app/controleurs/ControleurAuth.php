<?php

require_once CHEMIN_RACINE . '/app/modeles/Personne.php';
require_once CHEMIN_RACINE . '/app/modeles/CreateurEvenement.php';
require_once CHEMIN_RACINE . '/app/modeles/InscriptionEnAttente.php';
require_once CHEMIN_RACINE . '/app/helpers/MailHelper.php';

class ControleurAuth
{
    private const TRANCHES_AGE = ['18-24', '25-34', '35-44', '45-54', '55+'];

    public function connexion(): void
    {
        if (isset($_SESSION['utilisateur'])) {
            $this->rediriger('accueil');
        }
        require_once CHEMIN_RACINE . '/app/vues/auth/connexion.php';
    }

    public function traiterConnexion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('auth/connexion');
        }

        $identifiant = trim($_POST['identifiant'] ?? $_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        if ($identifiant === '' || $motDePasse === '') {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Email ou téléphone et mot de passe sont requis.'];
            $this->rediriger('auth/connexion');
        }

        $modelePersonne = new Personne();
        $utilisateur = str_contains($identifiant, '@')
            ? $modelePersonne->trouverParEmail($identifiant)
            : $modelePersonne->trouverParTelephone($identifiant);

        if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Identifiant ou mot de passe incorrect.'];
            $this->rediriger('auth/connexion');
        }

        if (!empty($utilisateur['email']) && (int)$utilisateur['email_verifie'] !== 1) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Validez votre adresse email avant de vous connecter.'];
            $this->rediriger('auth/connexion');
        }

        $nomComplet = trim(($utilisateur['prenom'] ?? '') . ' ' . $utilisateur['nom']);
        $_SESSION['utilisateur'] = [
            'id_personne'     => $utilisateur['id_personne'],
            'nom'             => $nomComplet,
            'email'           => $utilisateur['email'],
            'nom_utilisateur' => $utilisateur['nom_utilisateur'],
            'role'            => $utilisateur['role'],
        ];

        if (in_array($utilisateur['role'], ['createur', 'admin'], true)) {
            $modeleCreateur = new CreateurEvenement();
            $createur = $modeleCreateur->obtenirParPersonne($utilisateur['id_personne']);
            if ($createur) {
                $_SESSION['createur'] = ['id_createur' => $createur['id_createur']];
            }
        }

        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Bienvenue, ' . htmlspecialchars($nomComplet) . ' !'];
        match ($utilisateur['role']) {
            'admin'          => $this->rediriger('admin/index'),
            'createur'       => $this->rediriger('createur/index'),
            'agent_securite' => $this->rediriger('billet/scanner'),
            default          => $this->rediriger('accueil'),
        };
    }

    public function inscription(): void
    {
        if (isset($_SESSION['utilisateur'])) {
            $this->rediriger('accueil');
        }
        require_once CHEMIN_RACINE . '/app/vues/auth/inscription.php';
    }

    public function traiterInscription(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('auth/inscription');
        }

        $methode = $_POST['methode'] ?? 'email';
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation_mot_de_passe'] ?? '';
        $cguAcceptee = isset($_POST['cgu_acceptee']);

        $_SESSION['form_inscription'] = [
            'methode'   => $methode,
            'email'     => $email,
            'telephone' => $telephone,
        ];

        if (!$cguAcceptee) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Vous devez accepter les conditions d’utilisation.'];
            $this->rediriger('auth/inscription');
        }

        if (!in_array($methode, ['email', 'telephone'], true)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Choisissez email ou téléphone.'];
            $this->rediriger('auth/inscription');
        }

        if (strlen($motDePasse) < 8 || $motDePasse !== $confirmation) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Le mot de passe doit contenir au moins 8 caractères et les deux champs doivent correspondre.'];
            $this->rediriger('auth/inscription');
        }

        $modelePersonne = new Personne();
        $modeleEnAttente = new InscriptionEnAttente();

        if ($methode === 'email') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Adresse email invalide.'];
                $this->rediriger('auth/inscription');
            }
            if ($modelePersonne->emailExiste($email) || $modeleEnAttente->emailExiste($email)) {
                $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Cette adresse email est déjà utilisée.'];
                $this->rediriger('auth/inscription');
            }
        } else {
            if ($telephone === '') {
                $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Veuillez saisir votre numéro de téléphone.'];
                $this->rediriger('auth/inscription');
            }
            if ($modelePersonne->telephoneExiste($telephone) || $modeleEnAttente->telephoneExiste($telephone)) {
                $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Ce numéro de téléphone est déjà utilisé.'];
                $this->rediriger('auth/inscription');
            }
        }

        $token = $methode === 'email' ? bin2hex(random_bytes(32)) : null;
        $expiration = $methode === 'email'
            ? date('Y-m-d H:i:s', time() + 3600)
            : null;

        $idInscription = $modeleEnAttente->creer([
            'email'            => $methode === 'email' ? $email : null,
            'telephone'        => $methode === 'telephone' ? $telephone : null,
            'mot_de_passe'     => password_hash($motDePasse, PASSWORD_BCRYPT),
            'token_validation' => $token,
            'expiration_token' => $expiration,
            'email_verifie'    => 0,
        ]);

        if (!$idInscription) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Impossible de démarrer l’inscription.'];
            $this->rediriger('auth/inscription');
        }

        $_SESSION['inscription_en_attente'] = [
            'id_inscription' => $idInscription,
            'methode'        => $methode,
        ];
        unset($_SESSION['form_inscription']);

        if ($methode === 'email') {
            $lien = URL_BASE . '/auth/validerEmail/' . $token;
            $envoye = MailHelper::envoyerValidationEmail($email, $lien);
            if (!$envoye) {
                $modeleEnAttente->supprimer($idInscription);
                unset($_SESSION['inscription_en_attente']);
                $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'L’email de validation n’a pas pu être envoyé.'];
                $this->rediriger('auth/inscription');
            }
            $this->rediriger('auth/attenteValidation');
        }

        $this->rediriger('auth/profil');
    }

    public function attenteValidation(): void
    {
        $this->exigerInscriptionEnAttente();
        require_once CHEMIN_RACINE . '/app/vues/auth/attente_validation.php';
    }

    public function validerEmail(string $token): void
    {
        $modeleEnAttente = new InscriptionEnAttente();
        $inscription = $modeleEnAttente->obtenirParToken($token);

        if (!$inscription) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Lien de validation invalide.'];
            $this->rediriger('auth/inscription');
        }

        if (strtotime($inscription['expiration_token']) < time()) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Ce lien de validation a expiré.'];
            $this->rediriger('auth/inscription');
        }

        $modeleEnAttente->marquerEmailVerifie((int)$inscription['id_inscription']);
        $_SESSION['inscription_en_attente'] = [
            'id_inscription' => (int)$inscription['id_inscription'],
            'methode'        => 'email',
        ];
        $this->rediriger('auth/profil');
    }

    public function renvoyerValidation(): void
    {
        $this->exigerInscriptionEnAttente();
        $modeleEnAttente = new InscriptionEnAttente();
        $inscription = $modeleEnAttente->obtenirParId((int)$_SESSION['inscription_en_attente']['id_inscription']);

        if (!$inscription || empty($inscription['email'])) {
            $this->rediriger('auth/inscription');
        }

        $token = bin2hex(random_bytes(32));
        $expiration = date('Y-m-d H:i:s', time() + 3600);
        $modeleEnAttente->mettreAJourToken((int)$inscription['id_inscription'], $token, $expiration);
        $lien = URL_BASE . '/auth/validerEmail/' . $token;

        if (!MailHelper::envoyerValidationEmail($inscription['email'], $lien)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'L’email de validation n’a pas pu être envoyé.'];
        } else {
            $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Un nouvel email de validation a été envoyé.'];
        }
        $this->rediriger('auth/attenteValidation');
    }

    public function profil(): void
    {
        $this->exigerInscriptionEnAttente();
        $modeleEnAttente = new InscriptionEnAttente();
        $inscription = $modeleEnAttente->obtenirParId((int)$_SESSION['inscription_en_attente']['id_inscription']);

        if (!$inscription) {
            unset($_SESSION['inscription_en_attente']);
            $this->rediriger('auth/inscription');
        }

        if (!empty($inscription['email']) && (int)$inscription['email_verifie'] !== 1) {
            $this->rediriger('auth/attenteValidation');
        }

        require_once CHEMIN_RACINE . '/app/vues/auth/profil.php';
    }

    public function traiterProfil(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('auth/profil');
        }

        $this->exigerInscriptionEnAttente();
        $modeleEnAttente = new InscriptionEnAttente();
        $inscription = $modeleEnAttente->obtenirParId((int)$_SESSION['inscription_en_attente']['id_inscription']);

        if (!$inscription) {
            unset($_SESSION['inscription_en_attente']);
            $this->rediriger('auth/inscription');
        }

        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $trancheAge = $_POST['tranche_age'] ?? '';

        if ($prenom === '' || $nom === '' || !in_array($trancheAge, self::TRANCHES_AGE, true)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Veuillez renseigner votre prénom, votre nom et votre tranche d’âge.'];
            $this->rediriger('auth/profil');
        }

        $modelePersonne = new Personne();
        $idPersonne = $modelePersonne->creerDepuisInscription([
            'id_inscription' => (int)$inscription['id_inscription'],
            'nom'            => $nom,
            'prenom'         => $prenom,
            'email'          => $inscription['email'],
            'telephone'      => $inscription['telephone'],
            'mot_de_passe'   => $inscription['mot_de_passe'],
            'role'           => 'visiteur',
            'cgu_acceptee'   => 1,
            'tranche_age'    => $trancheAge,
            'email_verifie'  => (int)$inscription['email_verifie'],
        ]);

        if (!$idPersonne) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Impossible de créer le compte.'];
            $this->rediriger('auth/profil');
        }

        unset($_SESSION['inscription_en_attente']);
        $_SESSION['utilisateur'] = [
            'id_personne'     => $idPersonne,
            'nom'             => trim($prenom . ' ' . $nom),
            'email'           => $inscription['email'],
            'nom_utilisateur' => null,
            'role'            => 'visiteur',
        ];
        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Votre compte a été créé avec succès.'];
        $this->rediriger('accueil');
    }

    public function deconnexion(): void
    {
        session_destroy();
        session_start();
        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Vous avez été déconnecté avec succès.'];
        $this->rediriger('accueil');
    }

    public function changerLangue(): void
    {
        $langue = $_GET['langue'] ?? 'fr';
        if (in_array($langue, ['fr', 'en'], true)) {
            $_SESSION['langue'] = $langue;
        }
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? URL_BASE));
        exit;
    }

    private function exigerInscriptionEnAttente(): void
    {
        if (empty($_SESSION['inscription_en_attente']['id_inscription'])) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Votre inscription a expiré. Recommencez.'];
            $this->rediriger('auth/inscription');
        }
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

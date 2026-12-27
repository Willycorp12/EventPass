<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Événement
// Fichier : app/controleurs/ControleurEvenement.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';
require_once CHEMIN_RACINE . '/app/modeles/Paiement.php';
require_once CHEMIN_RACINE . '/app/modeles/CreateurEvenement.php';
require_once CHEMIN_RACINE . '/app/modeles/Personne.php';

class ControleurEvenement
{

    private array $templatesDisponibles = [
        'standard',
        'mariage',
        'anniversaire',
        'gala',
        'concert',
        'conference'
    ];

    // -------------------------------------------------------
    // Formulaire de création
    // -------------------------------------------------------
    public function creer(): void
    {
        $this->exigerConnexion();

        require_once CHEMIN_RACINE . '/app/vues/evenement/creer.php';
    }

    // -------------------------------------------------------
    // Traitement de la création (POST)
    // -------------------------------------------------------
    public function traiterCreation(): void
    {
        $this->exigerConnexion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('evenement/creer');
        }

        $idCreateur = $this->obtenirOuCreerCreateur();

        $nomEvenement    = trim($_POST['nom_evenement']    ?? '');
        $nomOrganisateur = trim($_POST['nom_organisateur'] ?? $_SESSION['utilisateur']['nom'] ?? '');
        $description     = trim($_POST['description']      ?? '');
        $lieu            = trim($_POST['lieu']             ?? '');
        $dateEvenement   = $_POST['date_evenement']        ?? '';
        $heure           = $_POST['heure']                 ?? '';
        $prixBillet      = (int)($_POST['prix_billet']     ?? 0);
        $nombreBillets   = (int)($_POST['nombre_billets']  ?? 0);
        $template        = $_POST['template']              ?? $_SESSION['template_billet'] ?? 'standard';
        $couleurFond     = $_POST['couleur_fond']          ?? '#0066FF';
        $couleurTexte    = $_POST['couleur_texte']         ?? '#FFFFFF';
        $police          = $_POST['police']                ?? 'Syne';

        // Stocker le nom organisateur en session pour la génération des billets
        $_SESSION['nom_organisateur'] = $nomOrganisateur;

        // Validation template
        if (!in_array($template, $this->templatesDisponibles)) {
            $template = 'standard';
        }

        if (empty($nomEvenement) || empty($nomOrganisateur) || empty($lieu) || empty($dateEvenement) || empty($heure) || $nombreBillets <= 0 || $prixBillet < 0) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Veuillez remplir tous les champs obligatoires (nom événement, nom organisateur, lieu, date, heure).'];
            $this->rediriger('evenement/creer');
        }

        $cheminImage = null;
        if (!empty($_FILES['image_evenement']['name'])) {
            $cheminImage = $this->gererUploadImage($_FILES['image_evenement']);
            if ($cheminImage === false) {
                $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Format d\'image invalide. Utilisez JPG, PNG ou WEBP.'];
                $this->rediriger('evenement/creer');
            }
        }

        $modeleEvenement = new Evenement();

        $idEvenement = $modeleEvenement->creer([
            'id_createur'    => $idCreateur,
            'nom_evenement'  => $nomEvenement,
            'description'    => $description,
            'lieu'           => $lieu,
            'date_evenement' => $dateEvenement,
            'heure'          => $heure,
            'prix_billet'    => $prixBillet,
            'nombre_billets' => $nombreBillets,
            'image'          => $cheminImage,
            'template'       => $template,
            'couleur_fond'   => $couleurFond,
            'couleur_texte'  => $couleurTexte,
            'police'         => $police,
        ]);

        if (!$idEvenement) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Erreur lors de la création de l\'événement.'];
            $this->rediriger('evenement/creer');
        }

        $_SESSION['evenement_cree'] = $idEvenement;
        $_SESSION['nombre_billets'] = $nombreBillets;
        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Événement créé avec succès. Les billets seront générés après chaque réservation.'];
        $this->rediriger('evenement/detail/' . $idEvenement);
    }

    // -------------------------------------------------------
    // Liste des événements du créateur connecté
    // -------------------------------------------------------
    public function liste(): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $idCreateur      = $_SESSION['createur']['id_createur'] ?? null;
        $modeleEvenement = new Evenement();
        $evenements      = $modeleEvenement->obtenirParCreateur($idCreateur);

        require_once CHEMIN_RACINE . '/app/vues/evenement/liste.php';
    }

    // -------------------------------------------------------
    // Détail d'un événement
    // -------------------------------------------------------
    public function detail(int $idEvenement): void
    {
        $modeleEvenement = new Evenement();
        $evenement       = $modeleEvenement->obtenirParId($idEvenement);

        if (!$evenement) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Événement introuvable.'];
            $this->rediriger('evenement/liste');
        }

        require_once CHEMIN_RACINE . '/app/vues/evenement/detail.php';
    }

    // -------------------------------------------------------
    // Suppression d'un événement
    // -------------------------------------------------------
    public function supprimer(int $idEvenement): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $modeleEvenement = new Evenement();
        $modeleEvenement->supprimer($idEvenement);

        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Événement supprimé avec succès.'];
        $this->rediriger('evenement/liste');
    }

    // -------------------------------------------------------
    // Annuler un événement (billets restent valides)
    // -------------------------------------------------------
    public function annuler(int $idEvenement): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $modeleEvenement = new Evenement();
        $modeleEvenement->annuler($idEvenement);

        $_SESSION['message_flash'] = ['type' => 'info', 'texte' => 'Événement annulé. Les billets non distribués restent valides.'];
        $this->rediriger('evenement/liste');
    }

    // -------------------------------------------------------
    // Upload image événement
    // -------------------------------------------------------
    private function gererUploadImage(array $fichier): string|false
    {
        $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $extensionsAutorisees)) {
            return false;
        }

        $nomFichier  = uniqid('evt_', true) . '.' . $extension;
        $dossier     = CHEMIN_RACINE . '/uploads/evenements/';

        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $destination = $dossier . $nomFichier;
        if (move_uploaded_file($fichier['tmp_name'], $destination)) {
            return 'uploads/evenements/' . $nomFichier;
        }

        return false;
    }

    private function obtenirOuCreerCreateur(): int
    {
        $idPersonne = (int)$_SESSION['utilisateur']['id_personne'];
        $modeleCreateur = new CreateurEvenement();
        $createur = $modeleCreateur->obtenirParPersonne($idPersonne);

        if (!$createur) {
            $idCreateur = $modeleCreateur->creer($idPersonne);
            if (!$idCreateur) {
                $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Impossible de créer le profil organisateur.'];
                $this->rediriger('evenement/creer');
            }
            $modelePersonne = new Personne();
            $modelePersonne->mettreAJourRole($idPersonne, 'createur');
            $_SESSION['utilisateur']['role'] = 'createur';
        } else {
            $idCreateur = (int)$createur['id_createur'];
        }

        $_SESSION['createur'] = ['id_createur' => $idCreateur];
        return $idCreateur;
    }

    private function exigerConnexion(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Vous devez être connecté pour accéder à cette page.'];
            $this->rediriger('auth/connexion');
        }
    }

    private function exigerRole(array $roles): void
    {
        $roleActuel = $_SESSION['utilisateur']['role'] ?? '';
        if (!in_array($roleActuel, $roles)) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Accès refusé.'];
            $this->rediriger('accueil');
        }
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

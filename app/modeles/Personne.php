<?php
// ============================================================
// EVENTPASS v2 — Modèle Personne
// Fichier : app/modeles/Personne.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Personne
{

    private PDO $bd;

    public function __construct()
    {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Créer une nouvelle personne
    public function creer(array $donnees): int|false
    {
        $requete = $this->bd->prepare("
            INSERT INTO personne
                (nom, prenom, email, nom_utilisateur, mot_de_passe, telephone,
                 role, cgu_acceptee, tranche_age, email_verifie)
            VALUES
                (:nom, :prenom, :email, :nom_utilisateur, :mot_de_passe, :telephone,
                 :role, :cgu_acceptee, :tranche_age, :email_verifie)
        ");
        $resultat = $requete->execute([
            ':nom'             => $donnees['nom'],
            ':prenom'          => $donnees['prenom'] ?? null,
            ':email'           => $donnees['email'] ?? null,
            ':nom_utilisateur' => $donnees['nom_utilisateur'] ?? null,
            ':mot_de_passe'    => $donnees['mot_de_passe'],
            ':telephone'       => $donnees['telephone'] ?? null,
            ':role'            => $donnees['role'] ?? 'visiteur',
            ':cgu_acceptee'    => $donnees['cgu_acceptee'] ?? 0,
            ':tranche_age'     => $donnees['tranche_age'] ?? null,
            ':email_verifie'   => $donnees['email_verifie'] ?? 0,
        ]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir tous les utilisateurs
    public function obtenirTous(): array
    {
        return $this->bd->query("
            SELECT id_personne, nom, prenom, email, nom_utilisateur,
                   telephone, role, cgu_acceptee, tranche_age, email_verifie,
                   date_inscription
            FROM personne
            ORDER BY date_inscription DESC
        ")->fetchAll();
    }

    // Obtenir par ID
    public function obtenirParId(int $id): array|false
    {
        $requete = $this->bd->prepare("
            SELECT id_personne, nom, prenom, email, nom_utilisateur,
                   telephone, role, cgu_acceptee, tranche_age, email_verifie,
                   date_inscription
            FROM personne
            WHERE id_personne = :id
        ");
        $requete->execute([':id' => $id]);
        return $requete->fetch();
    }

    // Trouver par email (pour la connexion)
    public function trouverParEmail(string $email): array|false
    {
        $requete = $this->bd->prepare("
            SELECT * FROM personne WHERE email = :email LIMIT 1
        ");
        $requete->execute([':email' => $email]);
        return $requete->fetch();
    }

    public function trouverParTelephone(string $telephone): array|false
    {
        $requete = $this->bd->prepare("
            SELECT * FROM personne WHERE telephone = :telephone LIMIT 1
        ");
        $requete->execute([':telephone' => $telephone]);
        return $requete->fetch();
    }

    // Vérifier si un email existe déjà
    public function emailExiste(string $email): bool
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(*) FROM personne WHERE email = :email
        ");
        $requete->execute([':email' => $email]);
        return (int)$requete->fetchColumn() > 0;
    }

    public function telephoneExiste(string $telephone): bool
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(*) FROM personne WHERE telephone = :telephone
        ");
        $requete->execute([':telephone' => $telephone]);
        return (int)$requete->fetchColumn() > 0;
    }

    // Vérifier si un nom d'utilisateur existe déjà
    public function nomUtilisateurExiste(string $nomUtilisateur): bool
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(*) FROM personne WHERE nom_utilisateur = :nom_utilisateur
        ");
        $requete->execute([':nom_utilisateur' => $nomUtilisateur]);
        return (int)$requete->fetchColumn() > 0;
    }

    // Mettre à jour les informations
    public function mettreAJour(int $id, array $donnees): bool
    {
        $requete = $this->bd->prepare("
            UPDATE personne
            SET nom             = :nom,
                prenom          = :prenom,
                email           = :email,
                nom_utilisateur = :nom_utilisateur,
                telephone       = :telephone,
                role            = :role,
                tranche_age     = :tranche_age
            WHERE id_personne = :id
        ");
        return $requete->execute([
            ':nom'             => $donnees['nom'],
            ':prenom'          => $donnees['prenom'] ?? null,
            ':email'           => $donnees['email'] ?? null,
            ':nom_utilisateur' => $donnees['nom_utilisateur'] ?? null,
            ':telephone'       => $donnees['telephone'] ?? null,
            ':role'            => $donnees['role'],
            ':tranche_age'     => $donnees['tranche_age'] ?? null,
            ':id'              => $id,
        ]);
    }

    // Mettre à jour le rôle uniquement
    public function mettreAJourRole(int $id, string $role): bool
    {
        $requete = $this->bd->prepare("
            UPDATE personne SET role = :role WHERE id_personne = :id
        ");
        return $requete->execute([':role' => $role, ':id' => $id]);
    }

    // Supprimer un utilisateur
    public function supprimer(int $id): bool
    {
        $requete = $this->bd->prepare("
            DELETE FROM personne WHERE id_personne = :id
        ");
        return $requete->execute([':id' => $id]);
    }

    // Rechercher par nom, email ou nom d'utilisateur
    public function rechercher(string $terme): array
    {
        $requete = $this->bd->prepare("
            SELECT id_personne, nom, prenom, email, nom_utilisateur, telephone,
                   role, tranche_age, email_verifie, date_inscription
            FROM personne
            WHERE nom             LIKE :terme
               OR prenom          LIKE :terme
               OR email           LIKE :terme
               OR telephone       LIKE :terme
               OR nom_utilisateur LIKE :terme
            ORDER BY date_inscription DESC
        ");
        $requete->execute([':terme' => '%' . $terme . '%']);
        return $requete->fetchAll();
    }

    // Compter tous les utilisateurs
    public function compter(): int
    {
        return (int)$this->bd->query("SELECT COUNT(*) FROM personne")->fetchColumn();
    }

    // Compter par rôle
    public function compterParRole(string $role): int
    {
        $requete = $this->bd->prepare("SELECT COUNT(*) FROM personne WHERE role = :role");
        $requete->execute([':role' => $role]);
        return (int)$requete->fetchColumn();
    }

    // Obtenir les agents de sécurité
    public function obtenirAgents(): array
    {
        return $this->bd->query("
            SELECT id_personne, nom, prenom, email, nom_utilisateur, telephone
            FROM personne WHERE role = 'agent_securite'
            ORDER BY nom ASC
        ")->fetchAll();
    }

    public function creerDepuisInscription(array $donnees): int|false
    {
        try {
            $this->bd->beginTransaction();
            $idPersonne = $this->creer($donnees);

            if (!$idPersonne) {
                $this->bd->rollBack();
                return false;
            }

            $requete = $this->bd->prepare("
                DELETE FROM inscription_en_attente
                WHERE id_inscription = :id_inscription
            ");
            $requete->execute([':id_inscription' => $donnees['id_inscription']]);
            $this->bd->commit();
            return $idPersonne;
        } catch (PDOException $e) {
            if ($this->bd->inTransaction()) {
                $this->bd->rollBack();
            }
            error_log('Erreur création compte depuis inscription : ' . $e->getMessage());
            return false;
        }
    }
}

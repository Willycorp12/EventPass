<?php
// ============================================================
// EVENTPASS — Modèle Administrateur
// Fichier : app/modeles/Administrateur.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Administrateur {

    private PDO $bd;

    public function __construct() {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Créer un administrateur à partir d'une personne
    public function creer(int $idPersonne): int|false {
        $requete = $this->bd->prepare("
            INSERT INTO administrateur (id_personne)
            VALUES (:id_personne)
        ");
        $resultat = $requete->execute([':id_personne' => $idPersonne]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir l'administrateur lié à une personne
    public function obtenirParPersonne(int $idPersonne): array|false {
        $requete = $this->bd->prepare("
            SELECT a.*, p.nom, p.email, p.nom_utilisateur, p.telephone
            FROM administrateur a
            JOIN personne p ON a.id_personne = p.id_personne
            WHERE a.id_personne = :id_personne
            LIMIT 1
        ");
        $requete->execute([':id_personne' => $idPersonne]);
        return $requete->fetch();
    }

    // Obtenir tous les administrateurs
    public function obtenirTous(): array {
        return $this->bd->query("
            SELECT a.id_admin, p.nom, p.email, p.nom_utilisateur,
                   p.telephone, p.date_inscription
            FROM administrateur a
            JOIN personne p ON a.id_personne = p.id_personne
            ORDER BY p.date_inscription DESC
        ")->fetchAll();
    }

    // Supprimer un administrateur
    public function supprimer(int $idAdmin): bool {
        $requete = $this->bd->prepare("
            DELETE FROM administrateur WHERE id_admin = :id
        ");
        return $requete->execute([':id' => $idAdmin]);
    }
}
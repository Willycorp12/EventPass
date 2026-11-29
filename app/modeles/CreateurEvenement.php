<?php
// ============================================================
// EVENTPASS — Modèle Créateur d'événement
// Fichier : app/modeles/CreateurEvenement.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class CreateurEvenement {

    private PDO $bd;

    public function __construct() {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Créer un créateur lié à une personne
    public function creer(int $idPersonne): int|false {
        $requete = $this->bd->prepare("
            INSERT INTO createur_evenement (id_personne)
            VALUES (:id_personne)
        ");
        $resultat = $requete->execute([':id_personne' => $idPersonne]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir le créateur lié à une personne
    public function obtenirParPersonne(int $idPersonne): array|false {
        $requete = $this->bd->prepare("
            SELECT c.*, p.nom, p.email, p.nom_utilisateur, p.telephone
            FROM createur_evenement c
            JOIN personne p ON c.id_personne = p.id_personne
            WHERE c.id_personne = :id_personne
            LIMIT 1
        ");
        $requete->execute([':id_personne' => $idPersonne]);
        return $requete->fetch();
    }

    // Obtenir par id_createur
    public function obtenirParId(int $idCreateur): array|false {
        $requete = $this->bd->prepare("
            SELECT c.*, p.nom, p.email, p.nom_utilisateur, p.telephone
            FROM createur_evenement c
            JOIN personne p ON c.id_personne = p.id_personne
            WHERE c.id_createur = :id_createur
            LIMIT 1
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return $requete->fetch();
    }

    // Obtenir tous les créateurs
    public function obtenirTous(): array {
        return $this->bd->query("
            SELECT c.id_createur, p.nom, p.email,
                   p.nom_utilisateur, p.telephone, p.date_inscription
            FROM createur_evenement c
            JOIN personne p ON c.id_personne = p.id_personne
            ORDER BY p.date_inscription DESC
        ")->fetchAll();
    }

    // Supprimer un créateur
    public function supprimer(int $idCreateur): bool {
        $requete = $this->bd->prepare("
            DELETE FROM createur_evenement WHERE id_createur = :id
        ");
        return $requete->execute([':id' => $idCreateur]);
    }
}
<?php
// ============================================================
// EVENTPASS v2 — Modèle Commentaire
// Fichier : app/modeles/Commentaire.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Commentaire
{

    private PDO $bd;

    public function __construct()
    {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Obtenir tous les commentaires avec le nom de l'auteur
    public function obtenirTous(int $limite = 50): array
    {
        $requete = $this->bd->prepare("
            SELECT c.id_commentaire, c.message, c.date_commentaire,
                   p.nom, p.nom_utilisateur
            FROM commentaire c
            JOIN personne p ON c.id_personne = p.id_personne
            ORDER BY c.date_commentaire DESC
            LIMIT :limite
        ");
        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetchAll();
    }

    // Obtenir un commentaire par ID
    public function obtenirParId(int $id): array|false
    {
        $requete = $this->bd->prepare("
            SELECT c.*, p.nom, p.nom_utilisateur
            FROM commentaire c
            JOIN personne p ON c.id_personne = p.id_personne
            WHERE c.id_commentaire = :id
        ");
        $requete->execute([':id' => $id]);
        return $requete->fetch();
    }

    // Ajouter un commentaire
    public function ajouter(int $idPersonne, string $message): bool
    {
        $requete = $this->bd->prepare("
            INSERT INTO commentaire (id_personne, message)
            VALUES (:id_personne, :message)
        ");
        return $requete->execute([
            ':id_personne' => $idPersonne,
            ':message'     => htmlspecialchars(trim($message), ENT_QUOTES, 'UTF-8'),
        ]);
    }

    // Supprimer un commentaire
    public function supprimer(int $id): bool
    {
        $requete = $this->bd->prepare("
            DELETE FROM commentaire WHERE id_commentaire = :id
        ");
        return $requete->execute([':id' => $id]);
    }

    // Compter tous les commentaires
    public function compter(): int
    {
        return (int)$this->bd->query("SELECT COUNT(*) FROM commentaire")->fetchColumn();
    }

    // Obtenir une page de commentaires (pagination)
    public function obtenirPage(int $limite, int $decalage): array
    {
        $requete = $this->bd->prepare("
            SELECT c.id_commentaire, c.message, c.date_commentaire,
                   p.nom, p.nom_utilisateur
            FROM commentaire c
            JOIN personne p ON c.id_personne = p.id_personne
            ORDER BY c.date_commentaire DESC
            LIMIT :limite OFFSET :decalage
        ");
        $requete->bindValue(':limite',   $limite,   PDO::PARAM_INT);
        $requete->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetchAll();
    }
}

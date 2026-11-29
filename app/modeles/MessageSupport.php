<?php
// ============================================================
// EVENTPASS v2 — Modèle Message Support
// Fichier : app/modeles/MessageSupport.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class MessageSupport
{

    private PDO $bd;

    public function __construct()
    {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Créer un message de support
    public function creer(array $donnees): int|false
    {
        $requete = $this->bd->prepare("
            INSERT INTO message_support (id_personne, sujet, message)
            VALUES (:id_personne, :sujet, :message)
        ");
        $resultat = $requete->execute([
            ':id_personne' => $donnees['id_personne'],
            ':sujet'       => $donnees['sujet'],
            ':message'     => $donnees['message'],
        ]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir les messages d'un utilisateur
    public function obtenirParPersonne(int $idPersonne): array
    {
        $requete = $this->bd->prepare("
            SELECT * FROM message_support
            WHERE id_personne = :id_personne
            ORDER BY date_envoi DESC
        ");
        $requete->execute([':id_personne' => $idPersonne]);
        return $requete->fetchAll();
    }

    // Obtenir tous les messages (admin)
    public function obtenirTous(): array
    {
        return $this->bd->query("
            SELECT ms.*, p.nom AS nom_utilisateur, p.email AS email_utilisateur
            FROM message_support ms
            JOIN personne p ON ms.id_personne = p.id_personne
            ORDER BY ms.date_envoi DESC
        ")->fetchAll();
    }

    // Obtenir un message par ID
    public function obtenirParId(int $idMessage): array|false
    {
        $requete = $this->bd->prepare("
            SELECT ms.*, p.nom AS nom_utilisateur, p.email AS email_utilisateur
            FROM message_support ms
            JOIN personne p ON ms.id_personne = p.id_personne
            WHERE ms.id_message = :id
        ");
        $requete->execute([':id' => $idMessage]);
        return $requete->fetch();
    }

    // Répondre à un message
    public function repondre(int $idMessage, string $reponse): bool
    {
        $requete = $this->bd->prepare("
            UPDATE message_support
            SET reponse = :reponse,
                statut = 'resolu',
                date_reponse = NOW()
            WHERE id_message = :id
        ");
        return $requete->execute([':reponse' => $reponse, ':id' => $idMessage]);
    }

    // Changer le statut
    public function changerStatut(int $idMessage, string $statut): bool
    {
        $requete = $this->bd->prepare("
            UPDATE message_support SET statut = :statut WHERE id_message = :id
        ");
        return $requete->execute([':statut' => $statut, ':id' => $idMessage]);
    }

    // Compter les messages ouverts
    public function compterOuverts(): int
    {
        return (int)$this->bd->query("
            SELECT COUNT(*) FROM message_support WHERE statut = 'ouvert'
        ")->fetchColumn();
    }
}

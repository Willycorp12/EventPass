<?php
// ============================================================
// EVENTPASS — Modèle Notification
// Fichier : app/modeles/Notification.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Notification {

    private PDO $bd;

    public function __construct() {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Créer une notification
    public function creer(array $donnees): int|false {
        $requete = $this->bd->prepare("
            INSERT INTO notification (id_personne, message, statut)
            VALUES (:id_personne, :message, 'non_lu')
        ");
        $resultat = $requete->execute([
            ':id_personne' => $donnees['id_personne'],
            ':message'     => $donnees['message'],
        ]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir les notifications d'une personne
    public function obtenirParPersonne(int $idPersonne, int $limite = 20): array {
        $requete = $this->bd->prepare("
            SELECT * FROM notification
            WHERE id_personne = :id_personne
            ORDER BY date_notification DESC
            LIMIT :limite
        ");
        $requete->bindValue(':id_personne', $idPersonne, PDO::PARAM_INT);
        $requete->bindValue(':limite',      $limite,     PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetchAll();
    }

    // Compter les notifications non lues
    public function compterNonLues(int $idPersonne): int {
        $requete = $this->bd->prepare("
            SELECT COUNT(*) FROM notification
            WHERE id_personne = :id_personne
              AND statut = 'non_lu'
        ");
        $requete->execute([':id_personne' => $idPersonne]);
        return (int)$requete->fetchColumn();
    }

    // Marquer une notification comme lue
    public function marquerLue(int $idNotification): bool {
        $requete = $this->bd->prepare("
            UPDATE notification
            SET statut = 'lu'
            WHERE id_notification = :id
        ");
        return $requete->execute([':id' => $idNotification]);
    }

    // Marquer toutes les notifications d'une personne comme lues
    public function marquerToutesLues(int $idPersonne): bool {
        $requete = $this->bd->prepare("
            UPDATE notification
            SET statut = 'lu'
            WHERE id_personne = :id_personne
        ");
        return $requete->execute([':id_personne' => $idPersonne]);
    }

    // Supprimer les anciennes notifications (plus de 30 jours)
    public function purger(): bool {
        return (bool)$this->bd->exec("
            DELETE FROM notification
            WHERE date_notification < DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
    }
}
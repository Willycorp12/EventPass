<?php
// ============================================================
// EVENTPASS — Modèle Paiement
// Fichier : app/modeles/Paiement.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Paiement
{

    private PDO $bd;

    public function __construct()
    {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Créer un paiement
    public function creer(array $donnees): int|false
    {
        $requete = $this->bd->prepare("
            INSERT INTO paiement
                (id_createur, id_transaction, montant,
                 mode_paiement, statut, date_paiement, heure)
            VALUES
                (:id_createur, :id_transaction, :montant,
                 :mode_paiement, :statut, :date_paiement, :heure)
        ");
        $resultat = $requete->execute([
            ':id_createur'    => $donnees['id_createur'],
            ':id_transaction' => $donnees['id_transaction'],
            ':montant'        => $donnees['montant'],
            ':mode_paiement'  => $donnees['mode_paiement'],
            ':statut'         => $donnees['statut'] ?? 'en_attente',
            ':date_paiement'  => $donnees['date_paiement'],
            ':heure'          => $donnees['heure'],
        ]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir un paiement par ID
    public function obtenirParId(int $idPaiement): array|false
    {
        $requete = $this->bd->prepare("
            SELECT p.*, c_e.id_personne,
                   pe.nom AS nom_createur, pe.email AS email_createur
            FROM paiement p
            JOIN createur_evenement c_e ON p.id_createur = c_e.id_createur
            JOIN personne pe ON c_e.id_personne = pe.id_personne
            WHERE p.id_paiement = :id
        ");
        $requete->execute([':id' => $idPaiement]);
        return $requete->fetch();
    }

    // Obtenir les paiements d'un créateur
    public function obtenirParCreateur(int $idCreateur): array
    {
        $requete = $this->bd->prepare("
            SELECT * FROM paiement
            WHERE id_createur = :id_createur
            ORDER BY date_paiement DESC, heure DESC
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return $requete->fetchAll();
    }

    // Total payé par un créateur
    public function totalParCreateur(int $idCreateur): int
    {
        $requete = $this->bd->prepare("
            SELECT COALESCE(SUM(montant), 0)
            FROM paiement
            WHERE id_createur = :id_createur
              AND statut = 'valide'
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return (int)$requete->fetchColumn();
    }

    // Total global de tous les paiements (admin)
    public function totalGlobal(): int
    {
        return (int)$this->bd->query("
            SELECT COALESCE(SUM(montant), 0) FROM paiement WHERE statut = 'valide'
        ")->fetchColumn();
    }

    // Mettre à jour le statut d'un paiement
    public function mettreAJourStatut(int $idPaiement, string $statut): bool
    {
        $requete = $this->bd->prepare("
            UPDATE paiement SET statut = :statut WHERE id_paiement = :id
        ");
        return $requete->execute([':statut' => $statut, ':id' => $idPaiement]);
    }

    // Valider un paiement par sa référence de transaction (webhook NotchPay)
    public function validerParReference(string $reference): bool
    {
        $requete = $this->bd->prepare("
            UPDATE paiement SET statut = 'valide'
            WHERE id_transaction = :reference
              AND statut = 'en_attente'
        ");
        return $requete->execute([':reference' => $reference]);
    }

    // Obtenir tous les paiements (admin)
    public function obtenirTous(): array
    {
        return $this->bd->query("
            SELECT p.*, pe.nom AS nom_createur
            FROM paiement p
            JOIN createur_evenement c ON p.id_createur = c.id_createur
            JOIN personne pe ON c.id_personne = pe.id_personne
            ORDER BY p.date_paiement DESC
        ")->fetchAll();
    }
}

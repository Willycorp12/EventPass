<?php
// ============================================================
// EVENTPASS — Modèle Facture
// Fichier : app/modeles/Facture.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Facture {

    private PDO $bd;

    public function __construct() {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Créer une facture
    public function creer(array $donnees): int|false {
        $requete = $this->bd->prepare("
            INSERT INTO facture (numero_facture, id_paiement, montant, date_facture)
            VALUES (:numero_facture, :id_paiement, :montant, :date_facture)
        ");
        $resultat = $requete->execute([
            ':numero_facture' => $donnees['numero_facture'],
            ':id_paiement'    => $donnees['id_paiement'],
            ':montant'        => $donnees['montant'],
            ':date_facture'   => $donnees['date_facture'],
        ]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir une facture par ID avec détails du paiement
    public function obtenirParId(int $idFacture): array|false {
        $requete = $this->bd->prepare("
            SELECT f.*,
                   p.mode_paiement, p.id_transaction, p.statut AS statut_paiement,
                   p.date_paiement, p.heure AS heure_paiement,
                   pe.nom AS nom_createur, pe.email, pe.telephone
            FROM facture f
            JOIN paiement p  ON f.id_paiement = p.id_paiement
            JOIN createur_evenement c ON p.id_createur = c.id_createur
            JOIN personne pe ON c.id_personne = pe.id_personne
            WHERE f.id_facture = :id
        ");
        $requete->execute([':id' => $idFacture]);
        return $requete->fetch();
    }

    // Obtenir une facture par numéro
    public function obtenirParNumero(string $numero): array|false {
        $requete = $this->bd->prepare("
            SELECT * FROM facture WHERE numero_facture = :numero LIMIT 1
        ");
        $requete->execute([':numero' => $numero]);
        return $requete->fetch();
    }

    // Générer un numéro de facture unique au format EVP-FAC-001-26
    public function genererNumero(): string {
        $annee   = date('y'); // 2 chiffres de l'année ex: 26
        $requete = $this->bd->query("SELECT COUNT(*) FROM facture");
        $compte  = (int)$requete->fetchColumn() + 1;
        $numero  = str_pad($compte, 3, '0', STR_PAD_LEFT); // 001, 002...
        return PREFIXE_FACTURE . '-' . $numero . '-' . $annee;
    }

    // Obtenir toutes les factures d'un créateur
    public function obtenirParCreateur(int $idCreateur): array {
        $requete = $this->bd->prepare("
            SELECT f.*, p.mode_paiement, p.id_transaction
            FROM facture f
            JOIN paiement p ON f.id_paiement = p.id_paiement
            WHERE p.id_createur = :id_createur
            ORDER BY f.date_facture DESC
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return $requete->fetchAll();
    }

    // Obtenir toutes les factures (admin)
    public function obtenirToutes(): array {
        return $this->bd->query("
            SELECT f.*, pe.nom AS nom_createur, p.mode_paiement
            FROM facture f
            JOIN paiement p ON f.id_paiement = p.id_paiement
            JOIN createur_evenement c ON p.id_createur = c.id_createur
            JOIN personne pe ON c.id_personne = pe.id_personne
            ORDER BY f.date_facture DESC
        ")->fetchAll();
    }
}
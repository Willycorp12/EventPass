<?php

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Reservation
{
    private PDO $bd;

    public function __construct()
    {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    public function creerAvecPaiement(array $donnees): array|false
    {
        try {
            $this->bd->beginTransaction();

            $requeteEvenement = $this->bd->prepare("
                SELECT id_createur, prix_billet, nombre_billets, statut
                FROM evenement
                WHERE id_evenement = :id_evenement
                FOR UPDATE
            ");
            $requeteEvenement->execute([':id_evenement' => $donnees['id_evenement']]);
            $evenement = $requeteEvenement->fetch();

            $quantite = (int)$donnees['quantite'];
            if (!$evenement
                || $evenement['statut'] !== 'actif'
                || $quantite <= 0
                || $quantite > (int)$evenement['nombre_billets']) {
                $this->bd->rollBack();
                return false;
            }

            $prixUnitaire = (int)$evenement['prix_billet'];
            $montantTotal = $prixUnitaire * $quantite;
            $reference = 'RES-' . strtoupper(bin2hex(random_bytes(8)));
            $idTransaction = 'TXN-' . strtoupper(bin2hex(random_bytes(10)));

            $requetePaiement = $this->bd->prepare("
                INSERT INTO paiement
                    (id_createur, id_transaction, montant, mode_paiement, statut, date_paiement, heure)
                VALUES
                    (:id_createur, :id_transaction, :montant, :mode_paiement, 'valide', :date_paiement, :heure)
            ");
            $requetePaiement->execute([
                ':id_createur'    => $evenement['id_createur'],
                ':id_transaction' => $idTransaction,
                ':montant'        => $montantTotal,
                ':mode_paiement'  => $donnees['mode_paiement'],
                ':date_paiement'  => date('Y-m-d'),
                ':heure'          => date('H:i:s'),
            ]);
            $idPaiement = (int)$this->bd->lastInsertId();

            $requeteReservation = $this->bd->prepare("
                INSERT INTO reservation
                    (reference, id_evenement, id_paiement, nom_client, email_client,
                     telephone_client, quantite, prix_unitaire, montant_total, statut)
                VALUES
                    (:reference, :id_evenement, :id_paiement, :nom_client, :email_client,
                     :telephone_client, :quantite, :prix_unitaire, :montant_total, 'confirme')
            ");
            $requeteReservation->execute([
                ':reference'        => $reference,
                ':id_evenement'     => $donnees['id_evenement'],
                ':id_paiement'      => $idPaiement,
                ':nom_client'       => $donnees['nom_client'],
                ':email_client'     => $donnees['email_client'],
                ':telephone_client' => $donnees['telephone_client'],
                ':quantite'         => $quantite,
                ':prix_unitaire'    => $prixUnitaire,
                ':montant_total'    => $montantTotal,
            ]);
            $idReservation = (int)$this->bd->lastInsertId();

            $requeteMiseAJour = $this->bd->prepare("
                UPDATE evenement
                SET nombre_billets = nombre_billets - :quantite,
                    billets_vendus = billets_vendus + :quantite
                WHERE id_evenement = :id_evenement
                  AND nombre_billets >= :quantite
            ");
            $requeteMiseAJour->execute([
                ':quantite'     => $quantite,
                ':id_evenement' => $donnees['id_evenement'],
            ]);

            if ($requeteMiseAJour->rowCount() !== 1) {
                $this->bd->rollBack();
                return false;
            }

            $this->bd->commit();
            return [
                'id_reservation' => $idReservation,
                'id_paiement'    => $idPaiement,
                'reference'      => $reference,
            ];
        } catch (PDOException $e) {
            if ($this->bd->inTransaction()) {
                $this->bd->rollBack();
            }
            error_log('Erreur création réservation : ' . $e->getMessage());
            return false;
        }
    }

    public function obtenirParReference(string $reference): array|false
    {
        $requete = $this->bd->prepare("
            SELECT r.*, e.nom_evenement, e.date_evenement, e.heure, e.lieu,
                   e.image, e.template, e.couleur_fond, e.couleur_texte,
                   p.nom AS nom_createur
            FROM reservation r
            JOIN evenement e ON r.id_evenement = e.id_evenement
            JOIN createur_evenement c ON e.id_createur = c.id_createur
            JOIN personne p ON c.id_personne = p.id_personne
            WHERE r.reference = :reference
            LIMIT 1
        ");
        $requete->execute([':reference' => $reference]);
        return $requete->fetch();
    }

    public function compter(): int
    {
        return (int)$this->bd->query("SELECT COUNT(*) FROM reservation")->fetchColumn();
    }

    public function totalVentes(): int
    {
        return (int)$this->bd->query("
            SELECT COALESCE(SUM(montant_total), 0)
            FROM reservation
            WHERE statut = 'confirme'
        ")->fetchColumn();
    }

    public function obtenirRecentes(int $limite = 10): array
    {
        $requete = $this->bd->prepare("
            SELECT r.*, e.nom_evenement
            FROM reservation r
            JOIN evenement e ON r.id_evenement = e.id_evenement
            ORDER BY r.date_reservation DESC
            LIMIT :limite
        ");
        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->execute();
        return $requete->fetchAll();
    }
}

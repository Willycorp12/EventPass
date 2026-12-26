<?php
// ============================================================
// EVENTPASS v2 — Modèle Billet
// Fichier : app/modeles/Billet.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Billet
{

    private PDO $bd;

    public function __construct()
    {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Générer les billets pour un événement
    public function genererPourEvenement(
        int $idEvenement,
        int $nombre,
        array $evenement
    ): array {
        $billets = [];
        for ($i = 0; $i < $nombre; $i++) {
            $qrCode   = $this->genererQRCode($idEvenement, $i);
            $idBillet = $this->creer([
                'id_evenement' => $idEvenement,
                'qr_code'      => $qrCode,
                'statut'       => 'valide',
            ]);
            if ($idBillet) {
                $billets[] = [
                    'id_billet'    => $idBillet,
                    'id_evenement' => $idEvenement,
                    'qr_code'      => $qrCode,
                    'statut'       => 'valide',
                    'nom_invite'   => '',
                    'email_invite' => '',
                ];
            }

        }
        return $billets;
    }

    public function genererPourReservation(
        int $idReservation,
        int $nombre,
        array $evenement,
        string $nomInvite,
        string $emailInvite
    ): array {
        $billets = [];
        for ($i = 0; $i < $nombre; $i++) {
            $qrCode = $this->genererQRCode((int)$evenement['id_evenement'], $i);
            $idBillet = $this->creer([
                'id_evenement'  => $evenement['id_evenement'],
                'id_reservation' => $idReservation,
                'qr_code'       => $qrCode,
                'statut'        => 'valide',
                'nom_invite'    => $nomInvite,
                'email_invite'  => $emailInvite,
            ]);
            if ($idBillet) {
                $billets[] = [
                    'id_billet'     => $idBillet,
                    'id_evenement'  => $evenement['id_evenement'],
                    'id_reservation' => $idReservation,
                    'qr_code'       => $qrCode,
                    'statut'        => 'valide',
                    'nom_invite'    => $nomInvite,
                    'email_invite'  => $emailInvite,
                ];
            }
        }
        return $billets;
    }

    // Créer un billet en base
    public function creer(array $donnees): int|false
    {
        $requete = $this->bd->prepare("
            INSERT INTO billet
                (id_evenement, id_reservation, qr_code, statut, nom_invite, email_invite)
            VALUES
                (:id_evenement, :id_reservation, :qr_code, :statut, :nom_invite, :email_invite)
        ");
        $resultat = $requete->execute([
            ':id_evenement' => $donnees['id_evenement'],
            ':id_reservation' => $donnees['id_reservation'] ?? null,
            ':qr_code'      => $donnees['qr_code'],
            ':statut'       => $donnees['statut'] ?? 'valide',
            ':nom_invite'   => $donnees['nom_invite'] ?? null,
            ':email_invite' => $donnees['email_invite'] ?? null,
        ]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir un billet par ID
    public function obtenirParId(int $idBillet): array|false
    {
        $requete = $this->bd->prepare("
            SELECT b.*, e.nom_evenement, e.date_evenement, e.lieu, e.heure,
                   e.template, e.couleur_fond, e.couleur_texte, e.police
            FROM billet b
            JOIN evenement e ON b.id_evenement = e.id_evenement
            WHERE b.id_billet = :id
        ");
        $requete->execute([':id' => $idBillet]);
        return $requete->fetch();
    }

    // Obtenir un billet par QR code
    public function obtenirParQRCode(string $qrCode): array|false
    {
        $requete = $this->bd->prepare("
            SELECT b.*, e.nom_evenement, e.date_evenement,
                   e.lieu, e.heure, e.id_createur, e.statut AS statut_evenement
            FROM billet b
            JOIN evenement e ON b.id_evenement = e.id_evenement
            WHERE b.qr_code = :qr_code
            LIMIT 1
        ");
        $requete->execute([':qr_code' => $qrCode]);
        return $requete->fetch();
    }

    // Obtenir tous les billets d'un événement
    public function obtenirParEvenement(int $idEvenement): array
    {
        $requete = $this->bd->prepare("
            SELECT * FROM billet
            WHERE id_evenement = :id_evenement
            ORDER BY id_billet ASC
        ");
        $requete->execute([':id_evenement' => $idEvenement]);
        return $requete->fetchAll();
    }

    public function obtenirParReservation(int $idReservation): array
    {
        $requete = $this->bd->prepare("
            SELECT * FROM billet
            WHERE id_reservation = :id_reservation
            ORDER BY id_billet ASC
        ");
        $requete->execute([':id_reservation' => $idReservation]);
        return $requete->fetchAll();
    }

    // Obtenir les billets d'un créateur (tous événements)
    public function obtenirParCreateur(int $idCreateur): array
    {
        $requete = $this->bd->prepare("
            SELECT b.*, e.nom_evenement, e.date_evenement, e.lieu
            FROM billet b
            JOIN evenement e ON b.id_evenement = e.id_evenement
            WHERE e.id_createur = :id_createur
            ORDER BY e.id_evenement DESC, b.id_billet ASC
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return $requete->fetchAll();
    }

    // Mettre à jour le statut d'un billet
    public function mettreAJourStatut(int $idBillet, string $statut): bool
    {
        $dateScan = ($statut === 'en_cours') ? date('Y-m-d H:i:s') : null;
        $requete = $this->bd->prepare("
            UPDATE billet SET statut = :statut, date_scan = :date_scan WHERE id_billet = :id
        ");
        return $requete->execute([':statut' => $statut, ':date_scan' => $dateScan, ':id' => $idBillet]);
    }

    // Mettre à jour le nom de l'invité
    public function mettreAJourInvite(int $idBillet, string $nomInvite, string $emailInvite = ''): bool
    {
        $requete = $this->bd->prepare("
            UPDATE billet SET nom_invite = :nom_invite, email_invite = :email_invite
            WHERE id_billet = :id
        ");
        return $requete->execute([
            ':nom_invite'   => $nomInvite,
            ':email_invite' => $emailInvite ?: null,
            ':id'           => $idBillet,
        ]);
    }

    // Clôturer un événement (en_cours → utilise)
    public function cloturerEvenement(int $idEvenement): bool
    {
        $requete = $this->bd->prepare("
            UPDATE billet
            SET statut = 'utilise'
            WHERE id_evenement = :id_evenement
              AND statut = 'en_cours'
        ");
        return $requete->execute([':id_evenement' => $idEvenement]);
    }

    // Compter les billets par statut pour un événement
    public function compterParStatut(int $idEvenement, string $statut): int
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(*) FROM billet
            WHERE id_evenement = :id_evenement
              AND statut = :statut
        ");
        $requete->execute([
            ':id_evenement' => $idEvenement,
            ':statut'       => $statut,
        ]);
        return (int)$requete->fetchColumn();
    }

    // Compter les billets d'un créateur
    public function compterParCreateur(int $idCreateur): int
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(b.id_billet)
            FROM billet b
            JOIN evenement e ON b.id_evenement = e.id_evenement
            WHERE e.id_createur = :id_createur
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return (int)$requete->fetchColumn();
    }

    // Compter les billets utilisés d'un créateur
    public function compterUtilisesParCreateur(int $idCreateur): int
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(b.id_billet)
            FROM billet b
            JOIN evenement e ON b.id_evenement = e.id_evenement
            WHERE e.id_createur = :id_createur
              AND b.statut IN ('utilise', 'en_cours')
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return (int)$requete->fetchColumn();
    }

    // Compter tous les billets (admin)
    public function compterTous(): int
    {
        return (int)$this->bd->query("SELECT COUNT(*) FROM billet")->fetchColumn();
    }

    // Compter les billets déjà générés pour un événement
    public function compterParEvenement(int $idEvenement): int
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(*) FROM billet
            WHERE id_evenement = :id_evenement
        ");
        $requete->execute([':id_evenement' => $idEvenement]);
        return (int)$requete->fetchColumn();
    }

    // Marquer un billet comme distribué
    public function marquerDistribue(int $idBillet): bool
    {
        $requete = $this->bd->prepare("
            UPDATE billet SET distribue = 1 WHERE id_billet = :id
        ");
        return $requete->execute([':id' => $idBillet]);
    }

    // Vérifier si un billet est déjà distribué
    public function estDistribue(int $idBillet): bool
    {
        $requete = $this->bd->prepare("
            SELECT distribue FROM billet WHERE id_billet = :id
        ");
        $requete->execute([':id' => $idBillet]);
        return (bool)$requete->fetchColumn();
    }

    // Obtenir les billets scannés (présents) pour un événement
    public function obtenirPresents(int $idEvenement): array
    {
        $requete = $this->bd->prepare("
            SELECT * FROM billet
            WHERE id_evenement = :id_evenement
              AND statut IN ('en_cours', 'utilise')
            ORDER BY date_scan DESC
        ");
        $requete->execute([':id_evenement' => $idEvenement]);
        return $requete->fetchAll();
    }

    // Statistiques par heure pour analytics
    public function statsParHeure(int $idEvenement): array
    {
        $requete = $this->bd->prepare("
            SELECT HOUR(date_scan) AS heure, COUNT(*) AS nb
            FROM billet
            WHERE id_evenement = :id_evenement
              AND date_scan IS NOT NULL
            GROUP BY HOUR(date_scan)
            ORDER BY heure ASC
        ");
        $requete->execute([':id_evenement' => $idEvenement]);
        return $requete->fetchAll();
    }

    // Générer un QR code crypté unique
    private function genererQRCode(int $idEvenement, int $index): string
    {
        $donneesBrutes = 'EVP-' . $idEvenement . '-' . $index . '-' . uniqid() . '-' . time();
        return hash('sha256', $donneesBrutes);
    }
}

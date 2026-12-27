<?php
// ============================================================
// EVENTPASS v2 — Modèle Événement
// Fichier : app/modeles/Evenement.php
// ============================================================

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class Evenement
{

    private PDO $bd;

    public function __construct()
    {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    // Créer un événement
    public function creer(array $donnees): int|false
    {
        $requete = $this->bd->prepare("
            INSERT INTO evenement
                (id_createur, nom_evenement, description, lieu,
                 date_evenement, heure, prix_billet, nombre_billets, billets_vendus, image,
                 template, couleur_fond, couleur_texte, police)
            VALUES
                (:id_createur, :nom_evenement, :description, :lieu,
                 :date_evenement, :heure, :prix_billet, :nombre_billets, 0, :image,
                 :template, :couleur_fond, :couleur_texte, :police)
        ");
        $resultat = $requete->execute([
            ':id_createur'    => $donnees['id_createur'],
            ':nom_evenement'  => $donnees['nom_evenement'],
            ':description'    => $donnees['description'] ?? null,
            ':lieu'           => $donnees['lieu'],
            ':date_evenement' => $donnees['date_evenement'],
            ':heure'          => $donnees['heure'],
            ':prix_billet'    => $donnees['prix_billet'] ?? PRIX_BILLET,
            ':nombre_billets' => $donnees['nombre_billets'],
            ':image'          => $donnees['image'] ?? null,
            ':template'       => $donnees['template'] ?? 'standard',
            ':couleur_fond'   => $donnees['couleur_fond'] ?? '#0066FF',
            ':couleur_texte'  => $donnees['couleur_texte'] ?? '#FFFFFF',
            ':police'         => $donnees['police'] ?? 'Syne',
        ]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    // Obtenir tous les événements (admin)
    public function obtenirTous(): array
    {
        return $this->bd->query("
            SELECT e.*, p.nom AS nom_createur
            FROM evenement e
            JOIN createur_evenement c ON e.id_createur = c.id_createur
            JOIN personne p ON c.id_personne = p.id_personne
            ORDER BY e.date_evenement DESC
        ")->fetchAll();
    }

    // Obtenir les événements publiés et disponibles
    public function obtenirActifs(): array
    {
        return $this->bd->query("
            SELECT e.*, p.nom AS nom_createur
            FROM evenement e
            JOIN createur_evenement c ON e.id_createur = c.id_createur
            JOIN personne p ON c.id_personne = p.id_personne
            WHERE e.statut = 'actif'
              AND e.date_evenement >= CURDATE()
              AND e.nombre_billets > 0
            ORDER BY e.date_evenement ASC
        ")->fetchAll();
    }

    // Obtenir les événements d'un créateur
    public function obtenirParCreateur(int $idCreateur): array
    {
        $requete = $this->bd->prepare("
            SELECT * FROM evenement
            WHERE id_createur = :id_createur
            ORDER BY date_evenement DESC
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return $requete->fetchAll();
    }

    // Obtenir un événement par ID
    public function obtenirParId(int $idEvenement): array|false
    {
        $requete = $this->bd->prepare("
            SELECT e.*, p.nom AS nom_createur, p.telephone AS telephone_createur
            FROM evenement e
            JOIN createur_evenement c ON e.id_createur = c.id_createur
            JOIN personne p ON c.id_personne = p.id_personne
            WHERE e.id_evenement = :id
        ");
        $requete->execute([':id' => $idEvenement]);
        return $requete->fetch();
    }

    // Obtenir le prochain événement d'un créateur
    public function obtenirProchain(int $idCreateur): array|false
    {
        $requete = $this->bd->prepare("
            SELECT * FROM evenement
            WHERE id_createur = :id_createur
              AND date_evenement >= CURDATE()
              AND statut = 'actif'
            ORDER BY date_evenement ASC
            LIMIT 1
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return $requete->fetch();
    }

    // Mettre à jour un événement
    public function mettreAJour(int $idEvenement, array $donnees): bool
    {
        $requete = $this->bd->prepare("
            UPDATE evenement
            SET nom_evenement  = :nom_evenement,
                description    = :description,
                lieu           = :lieu,
                date_evenement = :date_evenement,
                heure          = :heure,
                prix_billet    = :prix_billet,
                nombre_billets = :nombre_billets,
                template       = :template,
                couleur_fond   = :couleur_fond,
                couleur_texte  = :couleur_texte,
                police         = :police
            WHERE id_evenement = :id
        ");
        return $requete->execute([
            ':nom_evenement'  => $donnees['nom_evenement'],
            ':description'    => $donnees['description'] ?? null,
            ':lieu'           => $donnees['lieu'],
            ':date_evenement' => $donnees['date_evenement'],
            ':heure'          => $donnees['heure'],
            ':prix_billet'    => $donnees['prix_billet'],
            ':nombre_billets' => $donnees['nombre_billets'],
            ':template'       => $donnees['template'] ?? 'standard',
            ':couleur_fond'   => $donnees['couleur_fond'] ?? '#0066FF',
            ':couleur_texte'  => $donnees['couleur_texte'] ?? '#FFFFFF',
            ':police'         => $donnees['police'] ?? 'Syne',
            ':id'             => $idEvenement,
        ]);
    }

    // Décrémenter les billets disponibles
    public function decrementerBillets(int $idEvenement): int
    {
        // Utiliser CASE pour éviter le dépassement UNSIGNED
        $this->bd->prepare("
            UPDATE evenement
            SET nombre_billets = CASE
                WHEN nombre_billets > 0 THEN nombre_billets - 1
                ELSE 0
            END
            WHERE id_evenement = :id
        ")->execute([':id' => $idEvenement]);

        $requete = $this->bd->prepare("
            SELECT nombre_billets FROM evenement WHERE id_evenement = :id
        ");
        $requete->execute([':id' => $idEvenement]);
        return (int)$requete->fetchColumn();
    }

    // Supprimer un événement
    public function supprimer(int $idEvenement): bool
    {
        $requete = $this->bd->prepare("
            DELETE FROM evenement WHERE id_evenement = :id
        ");
        return $requete->execute([':id' => $idEvenement]);
    }

    // Annuler un événement (les billets restent valides)
    public function annuler(int $idEvenement): bool
    {
        $requete = $this->bd->prepare("
            UPDATE evenement SET statut = 'annule' WHERE id_evenement = :id
        ");
        return $requete->execute([':id' => $idEvenement]);
    }

    // Rechercher un événement
    public function rechercher(string $terme): array
    {
        $requete = $this->bd->prepare("
            SELECT e.*, p.nom AS nom_createur
            FROM evenement e
            JOIN createur_evenement c ON e.id_createur = c.id_createur
            JOIN personne p ON c.id_personne = p.id_personne
            WHERE e.nom_evenement LIKE :terme
               OR e.lieu          LIKE :terme
               OR p.nom           LIKE :terme
            ORDER BY e.date_evenement DESC
        ");
        $requete->execute([':terme' => '%' . $terme . '%']);
        return $requete->fetchAll();
    }

    // Compter tous les événements
    public function compterTous(): int
    {
        return (int)$this->bd->query("SELECT COUNT(*) FROM evenement")->fetchColumn();
    }

    // Statistiques pour analytics
    public function statsParMois(int $idCreateur): array
    {
        $requete = $this->bd->prepare("
            SELECT DATE_FORMAT(date_creation, '%Y-%m') AS mois, COUNT(*) AS nb
            FROM evenement
            WHERE id_createur = :id_createur
            GROUP BY mois
            ORDER BY mois ASC
            LIMIT 12
        ");
        $requete->execute([':id_createur' => $idCreateur]);
        return $requete->fetchAll();
    }
}

<?php

require_once CHEMIN_RACINE . '/config/base_de_donnees.php';

class InscriptionEnAttente
{
    private PDO $bd;

    public function __construct()
    {
        $this->bd = ConnexionBD::obtenirInstance();
    }

    public function creer(array $donnees): int|false
    {
        $requete = $this->bd->prepare("
            INSERT INTO inscription_en_attente
                (email, telephone, mot_de_passe, token_validation, expiration_token,
                 email_verifie)
            VALUES
                (:email, :telephone, :mot_de_passe, :token_validation, :expiration_token,
                 :email_verifie)
        ");
        $resultat = $requete->execute([
            ':email'            => $donnees['email'] ?? null,
            ':telephone'        => $donnees['telephone'] ?? null,
            ':mot_de_passe'     => $donnees['mot_de_passe'],
            ':token_validation' => $donnees['token_validation'] ?? null,
            ':expiration_token' => $donnees['expiration_token'] ?? null,
            ':email_verifie'    => $donnees['email_verifie'] ?? 0,
        ]);
        return $resultat ? (int)$this->bd->lastInsertId() : false;
    }

    public function obtenirParId(int $idInscription): array|false
    {
        $requete = $this->bd->prepare("
            SELECT * FROM inscription_en_attente
            WHERE id_inscription = :id
            LIMIT 1
        ");
        $requete->execute([':id' => $idInscription]);
        return $requete->fetch();
    }

    public function obtenirParToken(string $token): array|false
    {
        $requete = $this->bd->prepare("
            SELECT * FROM inscription_en_attente
            WHERE token_validation = :token
            LIMIT 1
        ");
        $requete->execute([':token' => $token]);
        return $requete->fetch();
    }

    public function emailExiste(string $email): bool
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(*) FROM inscription_en_attente WHERE email = :email
        ");
        $requete->execute([':email' => $email]);
        return (int)$requete->fetchColumn() > 0;
    }

    public function telephoneExiste(string $telephone): bool
    {
        $requete = $this->bd->prepare("
            SELECT COUNT(*) FROM inscription_en_attente WHERE telephone = :telephone
        ");
        $requete->execute([':telephone' => $telephone]);
        return (int)$requete->fetchColumn() > 0;
    }

    public function marquerEmailVerifie(int $idInscription): bool
    {
        $requete = $this->bd->prepare("
            UPDATE inscription_en_attente
            SET email_verifie = 1, token_validation = NULL, expiration_token = NULL
            WHERE id_inscription = :id
        ");
        return $requete->execute([':id' => $idInscription]);
    }

    public function mettreAJourToken(int $idInscription, string $token, string $expiration): bool
    {
        $requete = $this->bd->prepare("
            UPDATE inscription_en_attente
            SET token_validation = :token, expiration_token = :expiration
            WHERE id_inscription = :id
        ");
        return $requete->execute([
            ':token'      => $token,
            ':expiration' => $expiration,
            ':id'         => $idInscription,
        ]);
    }

    public function supprimer(int $idInscription): bool
    {
        $requete = $this->bd->prepare("
            DELETE FROM inscription_en_attente WHERE id_inscription = :id
        ");
        return $requete->execute([':id' => $idInscription]);
    }
}

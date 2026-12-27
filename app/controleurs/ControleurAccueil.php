<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Accueil
// Fichier : app/controleurs/ControleurAccueil.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Commentaire.php';
require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';

class ControleurAccueil
{

    public function index(): void
    {
        $modeleCommentaire = new Commentaire();
        $commentaires      = $modeleCommentaire->obtenirTous(10);
        $nombreCommentaires = $modeleCommentaire->compter();
        $modeleEvenement = new Evenement();
        $evenements = $modeleEvenement->obtenirActifs();

        require_once CHEMIN_RACINE . '/app/vues/accueil/index.php';
    }
}

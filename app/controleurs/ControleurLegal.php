<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Pages Légales
// Fichier : app/controleurs/ControleurLegal.php
// ============================================================

class ControleurLegal
{

    public function politique(): void
    {
        require_once CHEMIN_RACINE . '/app/vues/legal/politique.php';
    }

    public function cgu(): void
    {
        require_once CHEMIN_RACINE . '/app/vues/legal/cgu.php';
    }
}

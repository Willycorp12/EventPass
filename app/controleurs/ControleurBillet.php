<?php
// ============================================================
// EVENTPASS v2 — Contrôleur Billet
// Fichier : app/controleurs/ControleurBillet.php
// ============================================================

require_once CHEMIN_RACINE . '/app/modeles/Billet.php';
require_once CHEMIN_RACINE . '/app/modeles/Evenement.php';

class ControleurBillet
{

    // Templates disponibles avec leurs styles
    private array $templates = [
        'standard'     => ['couleur_fond' => '#0066FF', 'couleur_texte' => '#FFFFFF', 'emoji' => '🎫'],
        'mariage'      => ['couleur_fond' => '#F8F0E3', 'couleur_texte' => '#5C3D2E', 'emoji' => '💍'],
        'anniversaire' => ['couleur_fond' => '#FF6B9D', 'couleur_texte' => '#FFFFFF', 'emoji' => '🎂'],
        'gala'         => ['couleur_fond' => '#1A1A2E', 'couleur_texte' => '#FFD700', 'emoji' => '✨'],
        'concert'      => ['couleur_fond' => '#0D0D0D', 'couleur_texte' => '#FF4500', 'emoji' => '🎵'],
        'conference'   => ['couleur_fond' => '#2C3E50', 'couleur_texte' => '#ECF0F1', 'emoji' => '🎤'],
    ];

    // -------------------------------------------------------
    // Générer les billets après création d'un événement
    // -------------------------------------------------------
    public function generer(int $idEvenement): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $modeleEvenement = new Evenement();
        $evenement       = $modeleEvenement->obtenirParId($idEvenement);

        if (!$evenement) {
            $this->rediriger('evenement/liste');
        }

        $modeleBillet       = new Billet();
        $billetsDejaGeneres = $modeleBillet->compterParEvenement($idEvenement);

        if ($billetsDejaGeneres > 0) {
            $billets = $modeleBillet->obtenirParEvenement($idEvenement);
            require_once CHEMIN_RACINE . '/app/vues/billet/liste.php';
            return;
        }

        $nombreBillets = (int)($_SESSION['nombre_billets'] ?? 0);
        if ($nombreBillets <= 0) {
            $nombreBillets = (int)$evenement['nombre_billets'];
        }

        $billets = $modeleBillet->genererPourEvenement($idEvenement, $nombreBillets, $evenement);

        foreach ($billets as $billet) {
            $this->genererFichierHTMLBillet($billet, $evenement);
        }

        unset($_SESSION['nombre_billets'], $_SESSION['evenement_cree']);

        $billets = $modeleBillet->obtenirParEvenement($idEvenement);
        require_once CHEMIN_RACINE . '/app/vues/billet/liste.php';
    }

    // -------------------------------------------------------
    // Liste des billets — tous les événements du créateur
    // -------------------------------------------------------
    public function liste(): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $idPersonne = $_SESSION['utilisateur']['id_personne'];

        // Récupérer id_createur depuis la session ou la BD
        if (empty($_SESSION['createur']['id_createur'])) {
            require_once CHEMIN_RACINE . '/app/modeles/CreateurEvenement.php';
            $modeleCreateur = new CreateurEvenement();
            $createur       = $modeleCreateur->obtenirParPersonne($idPersonne);
            if ($createur) {
                $_SESSION['createur'] = ['id_createur' => $createur['id_createur']];
            }
        }

        $idCreateur   = $_SESSION['createur']['id_createur'] ?? null;
        $modeleBillet = new Billet();
        $billets      = $idCreateur ? $modeleBillet->obtenirParCreateur($idCreateur) : [];

        require_once CHEMIN_RACINE . '/app/vues/billet/liste.php';
    }

    // -------------------------------------------------------
    // Distribuer un billet
    // -------------------------------------------------------
    public function distribuer(int $idBillet): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        $modeleBillet = new Billet();
        $billet       = $modeleBillet->obtenirParId($idBillet);

        if (!$billet) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Billet introuvable.'];
            $this->rediriger('billet/liste');
        }

        if ($billet['distribue']) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Ce billet a déjà été distribué.'];
            $this->rediriger('billet/liste');
        }

        $lienBillet      = URL_BASE . '/billets/' . $billet['id_billet'] . '.html';
        $nomEvenement    = $billet['nom_evenement'] ?? 'Événement';
        $nomInvite       = $billet['nom_invite'] ?? '';
        $nomOrganisateur = $_SESSION['nom_organisateur'] ?? $_SESSION['utilisateur']['nom'] ?? 'EventPass';

        // Message de base avec nom organisateur
        $messageBase = '🎟️ Voici votre billet d\'invitation EventPass' . "\n"
            . 'De la part de : ' . $nomOrganisateur . "\n\n"
            . '📅 Événement : ' . $nomEvenement . "\n"
            . ($nomInvite ? '👤 Invité(e) : ' . $nomInvite . "\n" : '')
            . "\n"
            . '🔗 Voir votre billet : ' . $lienBillet . "\n\n"
            . '⚠️ Présentez ce QR code à l\'entrée. Ce billet est unique et personnel.';

        $methodes = [
            'whatsapp' => 'https://api.whatsapp.com/send?text=' . urlencode($messageBase),
            'email'    => 'mailto:?subject=' . urlencode('Votre billet d\'invitation — ' . $nomEvenement) .
                '&body=' . urlencode(
                    'Bonjour' . ($nomInvite ? ' ' . $nomInvite : '') . ',' . "\n\n"
                        . 'Voici votre billet d\'invitation EventPass.' . "\n"
                        . 'De la part de : ' . $nomOrganisateur . "\n\n"
                        . 'Événement : ' . $nomEvenement . "\n"
                        . 'Lien du billet : ' . $lienBillet . "\n\n"
                        . 'Présentez le QR code à l\'entrée. Ce billet est unique et personnel.' . "\n\n"
                        . 'EventPass'
                ),
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($lienBillet),
            'sms'      => 'sms:?body=' . urlencode(
                '🎟️ Billet d\'invitation EventPass de la part de ' . $nomOrganisateur
                    . ' — ' . $nomEvenement
                    . ' : ' . $lienBillet
            ),
        ];

        require_once CHEMIN_RACINE . '/app/vues/billet/distribuer.php';
    }

    // -------------------------------------------------------
    // Assigner un nom d'invité à un billet
    // -------------------------------------------------------
    public function assignerInvite(int $idBillet): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->rediriger('billet/liste');
        }

        $nomInvite   = trim($_POST['nom_invite'] ?? '');
        $emailInvite = trim($_POST['email_invite'] ?? '');

        $modeleBillet = new Billet();
        $billet       = $modeleBillet->obtenirParId($idBillet);

        if (!$billet) {
            $_SESSION['message_flash'] = ['type' => 'erreur', 'texte' => 'Billet introuvable.'];
            $this->rediriger('billet/liste');
        }

        $modeleBillet->mettreAJourInvite($idBillet, $nomInvite, $emailInvite);

        // Régénérer le fichier HTML avec le nom de l'invité
        $modeleEvenement = new Evenement();
        $evenement       = $modeleEvenement->obtenirParId($billet['id_evenement']);
        $billetMaj       = $modeleBillet->obtenirParId($idBillet);
        if ($evenement && $billetMaj) {
            $this->genererFichierHTMLBillet($billetMaj, $evenement);
        }

        $_SESSION['message_flash'] = ['type' => 'succes', 'texte' => 'Nom de l\'invité assigné avec succès.'];
        $this->rediriger('billet/liste');
    }

    // -------------------------------------------------------
    // Page de scan QR code
    // -------------------------------------------------------
    public function scanner(): void
    {
        $this->exigerConnexion();
        $this->exigerRole(['createur', 'admin', 'agent_securite']);

        $modeleEvenement = new Evenement();
        $idCreateur      = $_SESSION['createur']['id_createur'] ?? null;

        if ($idCreateur) {
            $evenements = $modeleEvenement->obtenirParCreateur($idCreateur);
        } else {
            // Agent de sécurité : tous les événements
            $evenements = $modeleEvenement->obtenirTous();
        }

        require_once CHEMIN_RACINE . '/app/vues/billet/scanner.php';
    }

    // -------------------------------------------------------
    // Traitement du scan (AJAX POST)
    // -------------------------------------------------------
    public function traiterScan(): void
    {
        ini_set('display_errors', '0');
        error_reporting(0);

        header('Content-Type: application/json');

        if (!isset($_SESSION['utilisateur'])) {
            echo json_encode(['statut' => 'erreur', 'message' => 'Session expirée. Reconnectez-vous.']);
            exit;
        }

        $donnees     = json_decode(file_get_contents('php://input'), true);
        $qrCode      = $donnees['qr_code']     ?? '';
        $idEvenement = (int)($donnees['id_evenement'] ?? 0);

        if (empty($qrCode) || $idEvenement <= 0) {
            echo json_encode(['statut' => 'erreur', 'message' => 'Données manquantes.']);
            exit;
        }

        try {
            $modeleBillet = new Billet();
            $billet       = $modeleBillet->obtenirParQRCode($qrCode);

            if (!$billet) {
                echo json_encode(['statut' => 'invalide', 'message' => 'Billet introuvable.', 'couleur' => 'danger']);
                exit;
            }

            if ((int)$billet['id_evenement'] !== $idEvenement) {
                echo json_encode(['statut' => 'invalide', 'message' => 'Ce billet n\'est pas valable pour cet événement.', 'couleur' => 'danger']);
                exit;
            }

            // Billet déjà scanné — bloquer le double scan
            if ($billet['statut'] === 'en_cours' || $billet['statut'] === 'utilise') {
                echo json_encode([
                    'statut'     => 'deja_utilise',
                    'message'    => 'Ce billet a déjà été scanné.',
                    'couleur'    => 'warning',
                    'nom_invite' => $billet['nom_invite'] ?? '',
                ]);
                exit;
            }

            $modeleBillet->mettreAJourStatut($billet['id_billet'], 'en_cours');
            $modeleEvenement = new Evenement();
            $billetsRestants = $modeleEvenement->decrementerBillets($idEvenement);

            echo json_encode([
                'statut'           => 'valide',
                'message'          => 'Billet valide ! Accès autorisé.',
                'couleur'          => 'success',
                'billets_restants' => $billetsRestants,
                'nom_invite'       => $billet['nom_invite'] ?? '',
            ]);
        } catch (Exception $e) {
            echo json_encode(['statut' => 'erreur', 'message' => 'Erreur serveur : ' . $e->getMessage()]);
        }

        exit;
    }

    // -------------------------------------------------------
    // Confirmer la distribution (AJAX)
    // -------------------------------------------------------
    public function confirmerDistribution(int $idBillet): void
    {
        $this->exigerConnexion();
        header('Content-Type: application/json');

        $modeleBillet = new Billet();
        $resultat     = $modeleBillet->marquerDistribue($idBillet);

        // Régénérer le fichier HTML avec le bandeau "Déjà distribué"
        if ($resultat) {
            $billet    = $modeleBillet->obtenirParId($idBillet);
            $modeleEvenement = new Evenement();
            $evenement = $modeleEvenement->obtenirParId($billet['id_evenement'] ?? 0);
            if ($billet && $evenement) {
                $this->genererFichierHTMLBillet($billet, $evenement);
            }
        }

        echo json_encode(['succes' => $resultat]);
        exit;
    }

    // -------------------------------------------------------
    // Générer le fichier HTML standalone du billet
    // -------------------------------------------------------
    private function genererFichierHTMLBillet(array $billet, array $evenement): void
    {
        $dossier = CHEMIN_RACINE . DIRECTORY_SEPARATOR . 'billets' . DIRECTORY_SEPARATOR;
        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $template    = $evenement['template'] ?? 'standard';
        $styleInfo   = $this->templates[$template] ?? $this->templates['standard'];
        $couleurFond = $evenement['couleur_fond'] ?? $styleInfo['couleur_fond'];
        $couleurTexte = $evenement['couleur_texte'] ?? $styleInfo['couleur_texte'];
        $police      = $evenement['police'] ?? 'Syne';
        $emoji       = $styleInfo['emoji'];

        $nomCreateur = $_SESSION['nom_organisateur'] ?? $_SESSION['utilisateur']['nom'] ?? 'Organisateur';
        $nomInvite   = $billet['nom_invite'] ?? '';
        $estDistribue = !empty($billet['distribue']);
        $idBilletPad = str_pad($billet['id_billet'], 4, '0', STR_PAD_LEFT);
        $qrCode      = $billet['qr_code'];

        // Générer le QR code en SVG via API Google Charts ou localement
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrCode);

        $imageEvenement = !empty($evenement['image'])
            ? URL_BASE . '/' . $evenement['image']
            : '';

        $html = $this->construireHTMLBillet([
            'id_billet'       => $idBilletPad,
            'nom_evenement'   => htmlspecialchars($evenement['nom_evenement']),
            'date'            => date('d/m/Y', strtotime($evenement['date_evenement'])),
            'heure'           => substr($evenement['heure'], 0, 5),
            'lieu'            => htmlspecialchars($evenement['lieu']),
            'nom_createur'    => htmlspecialchars($nomCreateur),
            'nom_invite'      => htmlspecialchars($nomInvite),
            'distribue'       => $estDistribue,
            'qr_code'         => $qrCode,
            'qr_url'          => $qrUrl,
            'image_evenement' => $imageEvenement,
            'couleur_fond'    => $couleurFond,
            'couleur_texte'   => $couleurTexte,
            'police'          => $police,
            'template'        => $template,
            'emoji'           => $emoji,
        ]);

        file_put_contents($dossier . $billet['id_billet'] . '.html', $html);
    }

    // -------------------------------------------------------
    // Construire le HTML du billet
    // -------------------------------------------------------
    private function construireHTMLBillet(array $d): string
    {
        $couleurFondClair = $this->eclaircirCouleur($d['couleur_fond']);
        $blocDistribue = !empty($d['distribue'])
            ? '<div style="background:#FEE2E2;border-left:4px solid #DC2626;border-radius:8px;padding:0.7rem 1rem;margin-bottom:1rem;font-weight:700;color:#991B1B;font-size:0.9rem;">🚫 Ce billet a déjà été distribué</div>'
            : '';
        $blocInvite = $this->htmlInvite($d['nom_invite'], $d['couleur_fond'], $couleurFondClair);

        $cf  = $d['couleur_fond'];
        $ct  = $d['couleur_texte'];
        $pol = $d['police'];
        $cfc = $couleurFondClair;

        $html  = '<!DOCTYPE html><html lang="fr"><head>';
        $html .= '<meta charset="UTF-8">';
        $html .= '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
        $html .= '<title>Billet #' . $d['id_billet'] . ' — ' . $d['nom_evenement'] . '</title>';
        $html .= '<link href="https://fonts.googleapis.com/css2?family=' . $pol . ':wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">';
        $html .= '<style>';
        $html .= '* { box-sizing: border-box; margin: 0; padding: 0; }';
        $html .= 'body { font-family: "DM Sans", sans-serif; background: #f0f4ff; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 2rem; }';
        $html .= '.billet { background: white; border-radius: 20px; overflow: hidden; max-width: 480px; width: 100%; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }';
        $html .= '.billet-entete { background: ' . $cf . '; color: ' . $ct . '; padding: 2rem; text-align: center; position: relative; }';
        $html .= '.billet-entete::after { content: ""; position: absolute; bottom: -20px; left: 0; right: 0; height: 40px; background: white; border-radius: 50% 50% 0 0; }';
        $html .= '.billet-emoji { font-size: 3rem; margin-bottom: 0.5rem; }';
        $html .= '.billet-titre { font-family: "' . $pol . '", sans-serif; font-size: 1.5rem; font-weight: 800; margin-bottom: 0.3rem; }';
        $html .= '.billet-organisateur { font-size: 0.85rem; opacity: 0.85; }';
        $html .= '.billet-corps { padding: 2.5rem 2rem 2rem; }';
        $html .= '.billet-invite { background: ' . $cfc . '; border-left: 4px solid ' . $cf . '; border-radius: 8px; padding: 0.8rem 1rem; margin-bottom: 1.5rem; font-weight: 700; font-size: 1.05rem; color: ' . $cf . '; }';
        $html .= '.billet-infos { display: grid; gap: 0.8rem; margin-bottom: 1.5rem; }';
        $html .= '.billet-info-ligne { display: flex; align-items: center; gap: 10px; font-size: 0.92rem; color: #444; }';
        $html .= '.billet-info-icone { width: 32px; height: 32px; background: ' . $cfc . '; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }';
        $html .= '.billet-separateur { border: none; border-top: 2px dashed #e0e7ff; margin: 1.5rem 0; }';
        $html .= '.billet-qr { text-align: center; }';
        $html .= '.billet-qr img { width: 180px; height: 180px; border: 3px solid ' . $cf . '; border-radius: 12px; padding: 8px; }';
        $html .= '.billet-qr-code { font-family: monospace; font-size: 0.7rem; color: #999; margin-top: 0.5rem; word-break: break-all; }';
        $html .= '.billet-id { text-align: center; margin-top: 1rem; font-size: 0.8rem; color: #999; }';
        $html .= '.billet-statut { background: #dcfce7; color: #166534; border-radius: 50px; padding: 0.4rem 1rem; font-weight: 700; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px; margin-top: 1rem; }';
        $html .= '.billet-pied { background: ' . $cf . '; color: ' . $ct . '; padding: 1rem; text-align: center; font-size: 0.8rem; opacity: 0.9; }';
        $html .= '@media print { body { background: white; padding: 0; } .billet { box-shadow: none; max-width: 100%; } }';
        $html .= '</style></head><body>';
        $html .= '<div class="billet">';
        $html .= '<div class="billet-entete">';
        $html .= '<div class="billet-emoji">' . $d['emoji'] . '</div>';
        $html .= '<div class="billet-titre">' . $d['nom_evenement'] . '</div>';
        $html .= '<div class="billet-organisateur">Organisé par ' . $d['nom_createur'] . '</div>';
        $html .= '</div>';
        $html .= '<div class="billet-corps">';
        $html .= $blocDistribue;
        $html .= $blocInvite;
        $html .= '<div class="billet-infos">';
        $html .= '<div class="billet-info-ligne"><div class="billet-info-icone">📅</div><div><strong>Date :</strong> ' . $d['date'] . '</div></div>';
        $html .= '<div class="billet-info-ligne"><div class="billet-info-icone">🕐</div><div><strong>Heure :</strong> ' . $d['heure'] . '</div></div>';
        $html .= '<div class="billet-info-ligne"><div class="billet-info-icone">📍</div><div><strong>Lieu :</strong> ' . $d['lieu'] . '</div></div>';
        $html .= '</div>';
        $html .= '<hr class="billet-separateur">';
        $html .= '<div class="billet-qr">';
        $html .= '<img src="' . $d['qr_url'] . '" alt="QR Code" onerror="this.style.display=\'none\'">';
        $html .= '<div class="billet-qr-code">' . $d['qr_code'] . '</div>';
        $html .= '<div class="billet-statut">✅ Billet valide</div>';
        $html .= '</div>';
        $html .= '<div class="billet-id">Billet N° ' . $d['id_billet'] . '</div>';
        $html .= '</div>';
        $html .= '<div class="billet-pied">🎫 EventPass — Plateforme de gestion des billets d\'invitation</div>';
        $html .= '</div></body></html>';

        return $html;
    }

    private function htmlInvite(string $nomInvite, string $couleurFond, string $couleurFondClair): string
    {
        if (empty($nomInvite)) return '';
        return '<div class="billet-invite" style="background:' . $couleurFondClair . ';border-left-color:' . $couleurFond . ';color:' . $couleurFond . '">👤 ' . $nomInvite . '</div>';
    }

    private function eclaircirCouleur(string $hex): string
    {
        // Retourne une version très claire de la couleur pour les fonds
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        // Mélanger avec blanc à 90%
        $r = (int)($r * 0.1 + 255 * 0.9);
        $g = (int)($g * 0.1 + 255 * 0.9);
        $b = (int)($b * 0.1 + 255 * 0.9);
        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    private function exigerConnexion(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            $this->rediriger('auth/connexion');
        }
    }

    private function exigerRole(array $roles): void
    {
        if (!in_array($_SESSION['utilisateur']['role'] ?? '', $roles)) {
            $this->rediriger('accueil');
        }
    }

    private function rediriger(string $url): void
    {
        header('Location: ' . URL_BASE . '/' . $url);
        exit;
    }
}

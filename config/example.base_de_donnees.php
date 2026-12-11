<?php
// ============================================================
// EVENTPASS v2 — Configuration
// Fichier : config/base_de_donnees.php
// ============================================================

// Masquer les erreurs PHP dans le navigateur (les logger dans error_log)
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

define('DB_HOTE',        'localhost');                        //Change this line
define('DB_NOM',         'eventpass');                        //Change this line
define('DB_UTILISATEUR', 'root');                             //Change this line
define('DB_MOT_PASSE',   '');                                 //Change this line
define('DB_CHARSET',     'utf8mb4');                          //Change this line

define('URL_BASE',       'http://localhost/EVPASS');            //Change this line
define('CHEMIN_RACINE',  dirname(__DIR__));

define('PRIX_BILLET',    1500);
define('PREFIXE_FACTURE', 'EVP-FAC');

// API Claude pour le ChatBot
define('CLAUDE_API_KEY', 'VOTRE_CLE_API_CLAUDE_ICI');
define('CLAUDE_MODEL',   'claude-haiku-4-5');

// Langue par défaut
define('LANGUE_DEFAUT',  'fr');

class ConnexionBD
{
    private static ?PDO $instance = null;
    private function __construct() {}
    private function __clone() {}

    public static function obtenirInstance(): PDO
    {
        if (self::$instance === null) {
            try {
                $dsn = 'mysql:host=' . DB_HOTE . ';dbname=' . DB_NOM . ';charset=' . DB_CHARSET;
                self::$instance = new PDO($dsn, DB_UTILISATEUR, DB_MOT_PASSE, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die('<div style="font-family:sans-serif;padding:2rem;color:#DC2626;background:#FEE2E2;border-radius:8px;margin:2rem;">
                    <h2>Erreur de connexion à la base de données</h2>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p>Vérifiez que XAMPP est démarré et que la base <strong>eventpass</strong> existe.</p>
                </div>');
            }
        }
        return self::$instance;
    }
}

// Fonctions utilitaires globales
function estGmail(string $email): bool
{
    return str_ends_with(strtolower(trim($email)), '@gmail.com');
}

function formaterMontant(int $montant): string
{
    return number_format($montant, 0, ',', ' ') . ' FCFA';
}

function obtenirLangue(): string
{
    return $_SESSION['langue'] ?? LANGUE_DEFAUT;
}

function t(string $cle): string
{
    static $traductions = null;
    if ($traductions === null) {
        $langue = obtenirLangue();
        $fichier = CHEMIN_RACINE . '/lang/' . $langue . '.php';
        if (file_exists($fichier)) {
            $traductions = require $fichier;
        } else {
            $traductions = require CHEMIN_RACINE . '/lang/fr.php';
        }
    }
    return $traductions[$cle] ?? $cle;
}

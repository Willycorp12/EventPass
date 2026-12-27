<?php
// ============================================================
// EVENTPASS — Helper Email
// Fichier : app/helpers/MailHelper.php
// ============================================================

require_once CHEMIN_RACINE . '/phpmailer/src/Exception.php';
require_once CHEMIN_RACINE . '/phpmailer/src/PHPMailer.php';
require_once CHEMIN_RACINE . '/phpmailer/src/SMTP.php';
require_once CHEMIN_RACINE . '/config/mail.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailHelper {

    // Envoyer un email simple
    public static function envoyer(
        string $destinataire,
        string $nomDestinataire,
        string $sujet,
        string $contenuHTML
    ): bool {
        $mail = new PHPMailer(true);

        try {
            // Configuration SMTP
            $mail->isSMTP();
            $mail->Host       = MAIL_HOTE;
            $mail->SMTPAuth   = true;
            $mail->Username   = MAIL_UTILISATEUR;
            $mail->Password   = MAIL_MOT_PASSE;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = MAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // Expéditeur
            $mail->setFrom(MAIL_FROM, MAIL_NOM);

            // Destinataire
            $mail->addAddress($destinataire, $nomDestinataire);

            // Contenu
            $mail->isHTML(true);
            $mail->Subject = $sujet;
            $mail->Body    = $contenuHTML;
            $mail->AltBody = strip_tags($contenuHTML);

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log('Erreur envoi email : ' . $mail->ErrorInfo);
            return false;
        }
    }

    // Envoyer notification avec template
    public static function envoyerNotification(
        string $destinataire,
        string $nomDestinataire,
        string $nomEvenement,
        string $message,
        string $lienBillet = ''
    ): bool {
        $sujet = '🎟️ EventPass — Notification : ' . $nomEvenement;

        $contenuHTML = '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: DM Sans, sans-serif; background: #F4F7FF; margin: 0; padding: 20px; }
                .conteneur { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,51,153,0.10); }
                .entete { background: linear-gradient(135deg, #003399, #0066FF); padding: 2rem; text-align: center; }
                .entete h1 { color: #FFD700; font-size: 1.8rem; margin: 0; }
                .entete p  { color: rgba(255,255,255,0.85); margin: 0.5rem 0 0; }
                .corps { padding: 2rem; }
                .corps h2 { color: #003399; font-size: 1.2rem; }
                .message { background: #E8F0FF; border-left: 4px solid #0066FF; padding: 1rem 1.2rem; border-radius: 8px; color: #1A1A2E; margin: 1rem 0; }
                .btn { display: inline-block; background: #0066FF; color: #fff !important; padding: 0.8rem 2rem; border-radius: 10px; text-decoration: none; font-weight: 700; margin-top: 1rem; }
                .pied { background: #F4F7FF; padding: 1rem 2rem; text-align: center; font-size: 0.8rem; color: #6B7280; }
            </style>
        </head>
        <body>
            <div class="conteneur">
                <div class="entete">
                    <h1>EventPass</h1>
                    <p>Notification pour ' . htmlspecialchars($nomEvenement) . '</p>
                </div>
                <div class="corps">
                    <h2>Bonjour ' . htmlspecialchars($nomDestinataire) . ' 👋</h2>
                    <p>Vous avez reçu une notification concernant l\'événement <strong>' . htmlspecialchars($nomEvenement) . '</strong> :</p>
                    <div class="message">' . nl2br(htmlspecialchars($message)) . '</div>
                    ' . (!empty($lienBillet) ? '<a href="' . $lienBillet . '" class="btn">🎟️ Voir mon billet</a>' : '') . '
                </div>
                <div class="pied">
                    EventPass — Plateforme de gestion des billets d\'invitation<br>
                    Cet email a été envoyé automatiquement, merci de ne pas y répondre.
                </div>
            </div>
        </body>
        </html>';

        return self::envoyer($destinataire, $nomDestinataire, $sujet, $contenuHTML);
    }

    // Envoyer billet par email
    public static function envoyerBillet(
        string $destinataire,
        string $nomDestinataire,
        string $nomEvenement,
        string $lienBillet,
        string $date,
        string $lieu
    ): bool {
        $sujet = '🎟️ Votre billet EventPass — ' . $nomEvenement;

        $contenuHTML = '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: DM Sans, sans-serif; background: #F4F7FF; margin: 0; padding: 20px; }
                .conteneur { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,51,153,0.10); }
                .entete { background: linear-gradient(135deg, #003399, #0066FF); padding: 2rem; text-align: center; }
                .entete h1 { color: #FFD700; font-size: 1.8rem; margin: 0; }
                .corps { padding: 2rem; }
                .info-ligne { display: flex; align-items: center; gap: 10px; padding: 0.6rem 0; border-bottom: 1px solid #E8F0FF; font-size: 0.95rem; color: #1A1A2E; }
                .btn { display: inline-block; background: #0066FF; color: #fff !important; padding: 0.8rem 2rem; border-radius: 10px; text-decoration: none; font-weight: 700; margin-top: 1.5rem; font-size: 1rem; }
                .note { background: #E8F0FF; border-radius: 8px; padding: 1rem; font-size: 0.85rem; color: #003399; margin-top: 1.5rem; }
                .pied { background: #F4F7FF; padding: 1rem 2rem; text-align: center; font-size: 0.8rem; color: #6B7280; }
            </style>
        </head>
        <body>
            <div class="conteneur">
                <div class="entete">
                    <h1>EventPass</h1>
                    <p>Votre billet est prêt !</p>
                </div>
                <div class="corps">
                    <h2 style="color:#003399">Bonjour ' . htmlspecialchars($nomDestinataire) . ' 🎉</h2>
                    <p>Vous avez été invité(e) à l\'événement <strong>' . htmlspecialchars($nomEvenement) . '</strong>.</p>
                    <div class="info-ligne">📅 <strong>Date :</strong> ' . $date . '</div>
                    <div class="info-ligne">📍 <strong>Lieu :</strong> ' . htmlspecialchars($lieu) . '</div>
                    <div style="text-align:center">
                        <a href="' . $lienBillet . '" class="btn">🎟️ Voir et télécharger mon billet</a>
                    </div>
                    <div class="note">
                        <strong>Important :</strong> Présentez le QR code de votre billet à l\'entrée de l\'événement. 
                        Ce billet est unique et ne peut être utilisé qu\'une seule fois.
                    </div>
                </div>
                <div class="pied">
                    EventPass — Plateforme de gestion des billets d\'invitation
                </div>
            </div>
        </body>
        </html>';

        return self::envoyer($destinataire, $nomDestinataire, $sujet, $contenuHTML);
    }

    public static function envoyerValidationEmail(
        string $destinataire,
        string $lienValidation
    ): bool {
        $sujet = 'EventPass — Validez votre adresse email';
        $contenuHTML = '
        <!DOCTYPE html>
        <html lang="fr">
        <head><meta charset="UTF-8"></head>
        <body style="font-family:Arial,sans-serif;background:#F4F7FF;margin:0;padding:24px;">
            <div style="max-width:560px;margin:auto;background:#fff;border-radius:16px;padding:32px;">
                <h1 style="color:#003399;">EventPass</h1>
                <p>Bonjour,</p>
                <p>Cliquez sur le bouton ci-dessous pour valider votre adresse email et continuer la création de votre compte.</p>
                <p style="text-align:center;margin:28px 0;">
                    <a href="' . htmlspecialchars($lienValidation) . '"
                       style="background:#0066FF;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;font-weight:bold;">
                        Valider mon email
                    </a>
                </p>
                <p>Ce lien expire dans une heure. Si vous n’avez pas demandé cette inscription, ignorez cet email.</p>
            </div>
        </body>
        </html>';

        return self::envoyer($destinataire, $destinataire, $sujet, $contenuHTML);
    }
}
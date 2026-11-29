<?php
// ============================================================
// EVENTPASS v2 — Contrôleur ChatBot IA
// Fichier : app/controleurs/ControleurChatbot.php
// ============================================================

class ControleurChatbot
{
    // -------------------------------------------------------
    // Endpoint AJAX pour le chatbot
    // -------------------------------------------------------
    public function repondre(): void
    {
        ini_set('display_errors', '0');
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['erreur' => 'Méthode non autorisée.']);
            exit;
        }

        $donnees  = json_decode(file_get_contents('php://input'), true);
        $message  = trim($donnees['message'] ?? '');
        $historique = $donnees['historique'] ?? [];

        if (empty($message)) {
            echo json_encode(['erreur' => 'Message vide.']);
            exit;
        }

        // Contexte système mis à jour
        $contexte = "Tu es l'assistant virtuel d'EventPass, une plateforme camerounaise de gestion de billets d'invitation. "
            . "Informations importantes sur EventPass :\n"
            . "- Prix du billet : 1 500 FCFA par billet\n"
            . "- Modes de paiement : Orange Money et Mobile Money (MTN)\n"
            . "- Les billets ont un QR code unique et sécurisé\n"
            . "- Un billet ne peut être scanné qu'une seule fois\n"
            . "- Les billets distribués sont marqués 'Déjà distribué' et ne peuvent plus être renvoyés\n"
            . "- Le scanner fonctionne hors ligne grâce à jsQR local\n"
            . "- Les analytics montrent le taux de présence en temps réel\n"
            . "- Seules les adresses Gmail (@gmail.com) sont acceptées pour l'inscription\n"
            . "- L'organisateur doit accepter les CGU à l'inscription\n"
            . "- Les messages au service client sont visibles uniquement par l'utilisateur et l'admin\n"
            . "- L'application est disponible en français et en anglais\n"
            . "Réponds toujours en français sauf si l'utilisateur écrit en anglais. "
            . "Sois concis, utile et chaleureux. "
            . "Si la question est hors sujet, redirige poliment vers EventPass.";

        $reponse = $this->appellerClaude($message, $contexte, $historique);

        echo json_encode(['reponse' => $reponse]);
        exit;
    }

    // -------------------------------------------------------
    // Appel API Claude avec historique de conversation
    // -------------------------------------------------------
    private function appellerClaude(string $message, string $contexte, array $historique = []): string
    {
        $apiKey = CLAUDE_API_KEY;

        if ($apiKey === 'VOTRE_CLE_API_CLAUDE_ICI' || empty($apiKey)) {
            return $this->reponseLocale($message);
        }

        // Construire les messages avec l'historique
        $messages = [];
        foreach ($historique as $h) {
            if (!empty($h['role']) && !empty($h['content'])) {
                $messages[] = ['role' => $h['role'], 'content' => $h['content']];
            }
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        $payload = json_encode([
            'model'      => CLAUDE_MODEL,
            'max_tokens' => 512,
            'system'     => $contexte,
            'messages'   => $messages,
        ]);

        $ch = curl_init('https://api.anthropic.com/v1/messages');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'x-api-key: ' . $apiKey,
                'anthropic-version: 2023-06-01',
            ],
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $resultat = curl_exec($ch);
        $erreur   = curl_error($ch);
        curl_close($ch);

        if ($erreur || !$resultat) {
            return $this->reponseLocale($message);
        }

        $data = json_decode($resultat, true);

        if (isset($data['content'][0]['text'])) {
            return $data['content'][0]['text'];
        }

        return $this->reponseLocale($message);
    }

    // -------------------------------------------------------
    // Réponses locales — mises à jour avec les vraies infos
    // -------------------------------------------------------
    private function reponseLocale(string $message): string
    {
        $msg = strtolower($message);

        $reponses = [
            // Prix
            [
                'mots' => ['prix', 'coute', 'coûte', 'tarif', 'combien', 'fcfa', '1500', '1 500'],
                'rep'  => "Le prix d'un billet EventPass est de **1 500 FCFA**. Ce tarif inclut la génération du QR code unique, la possibilité de distribuer le billet par WhatsApp/Email/SMS, et l'accès aux analytics de présence."
            ],
            // Paiement
            [
                'mots' => ['paiement', 'payer', 'orange money', 'mobile money', 'mtn', 'orange'],
                'rep'  => "EventPass accepte **Orange Money** et **Mobile Money (MTN)**. Lors du paiement, saisissez le nombre de billets souhaités, choisissez votre opérateur, entrez votre numéro de téléphone et confirmez. Une facture est générée automatiquement."
            ],
            // Créer événement
            [
                'mots' => ['créer', 'creer', 'nouvel', 'nouveau', 'événement', 'evenement', 'organiser'],
                'rep'  => "Pour créer un événement :\n1. Connectez-vous à votre compte\n2. Cliquez sur **Nouvel événement**\n3. Effectuez le paiement (1 500 FCFA/billet)\n4. Remplissez : nom de l'événement, nom de l'organisateur, lieu, date, heure\n5. Ajoutez une image optionnelle\n6. Les billets QR code sont générés automatiquement !"
            ],
            // Billets
            [
                'mots' => ['billet', 'ticket', 'générer', 'generer', 'qr code', 'qrcode'],
                'rep'  => "Les billets EventPass sont générés automatiquement après création de votre événement. Chaque billet a un **QR code unique et sécurisé**. Vous pouvez assigner un nom d'invité à chaque billet, puis le distribuer par WhatsApp, Email, SMS ou Facebook."
            ],
            // Distribution
            [
                'mots' => ['distribuer', 'distribu', 'envoyer', 'partager', 'whatsapp', 'sms', 'email'],
                'rep'  => "Pour distribuer un billet :\n1. Allez dans **Mes billets**\n2. Cliquez sur l'icône d'envoi à côté du billet\n3. Choisissez : WhatsApp, Email, SMS ou Facebook\n⚠️ Un billet ne peut être distribué **qu'une seule fois**. Une fois envoyé, il est marqué 'Déjà distribué'."
            ],
            // Scanner
            [
                'mots' => ['scanner', 'scan', 'caméra', 'camera', 'pointer', 'valider'],
                'rep'  => "Pour scanner les billets :\n1. Allez dans **Scanner** depuis la navbar\n2. Sélectionnez votre événement\n3. Cliquez **Démarrer le scan**\n4. Pointez la caméra vers le QR code\n✅ Billet valide → accès autorisé\n⚠️ Billet déjà scanné → accès refusé\n❌ QR invalide → billet non reconnu\n\nLe scanner fonctionne **sans internet** grâce à jsQR local."
            ],
            // Double scan
            [
                'mots' => ['deux fois', 'deuxième', 'rescanner', 'double', 'plusieurs fois'],
                'rep'  => "Un billet EventPass ne peut être scanné **qu'une seule fois**. Dès qu'il est scanné, son statut passe à 'en cours' et tout nouveau scan du même QR code affichera **'Ce billet a déjà été scanné'**. C'est la garantie anti-fraude d'EventPass."
            ],
            // Analytics
            [
                'mots' => ['analytics', 'statistique', 'rapport', 'présence', 'presence', 'graphique'],
                'rep'  => "Les **Analytics EventPass** vous donnent en temps réel :\n- Nombre total de billets\n- Nombre de présents scannés\n- Taux de présence (%)\n- Graphique des scans par heure\n- Liste complète des présents avec heure de scan\n- Export CSV de la liste\n\nAccédez-y depuis votre tableau de bord → icône graphique à côté de chaque événement."
            ],
            // Inscription / compte
            [
                'mots' => ['inscription', 'inscrire', 'compte', 'créer compte', 'gmail', 'email'],
                'rep'  => "Pour créer un compte EventPass :\n1. Cliquez sur **S'inscrire**\n2. Remplissez vos informations\n3. ⚠️ Seules les adresses **@gmail.com** sont acceptées\n4. Acceptez les CGU et la politique de confidentialité\n5. Votre compte est créé !"
            ],
            // Connexion
            [
                'mots' => ['connexion', 'connecter', 'login', 'mot de passe', 'mdp'],
                'rep'  => "Pour vous connecter à EventPass, utilisez votre adresse Gmail et votre mot de passe. Si vous avez oublié votre mot de passe, contactez le support via **Service client** dans le menu."
            ],
            // Service client / support
            [
                'mots' => ['support', 'aide', 'problème', 'probleme', 'service client', 'contacter'],
                'rep'  => "Pour contacter le support EventPass :\n1. Cliquez sur **Service client** dans la navbar\n2. Choisissez un sujet (paiement, billet, scan...)\n3. Décrivez votre problème\n4. Notre équipe vous répond rapidement\n\nVos messages sont **confidentiels** — seuls vous et l'administrateur pouvez les voir."
            ],
            // Langue
            [
                'mots' => ['langue', 'anglais', 'français', 'english', 'french', 'changer langue'],
                'rep'  => "EventPass est disponible en **français** et en **anglais**. Pour changer de langue, cliquez sur 🇫🇷 FR ou 🇬🇧 EN dans la barre de navigation en haut à droite."
            ],
            // Annulation
            [
                'mots' => ['annuler', 'annulation', 'annulé', 'reporter'],
                'rep'  => "Si votre événement est annulé, les billets **non distribués et non scannés** restent valides. Vous pouvez les conserver pour un futur événement. Les billets déjà distribués restent dans l'état 'distribué'."
            ],
            // Nom organisateur
            [
                'mots' => ['organisateur', 'nom organisateur', 'invité par', 'invite par'],
                'rep'  => "Le nom de l'organisateur apparaît sur chaque billet généré sous la forme **'Organisé par [votre nom]'**. Vous le saisissez lors de la création de l'événement. Il est pré-rempli avec votre nom de compte mais vous pouvez le modifier."
            ],
            // Facture
            [
                'mots' => ['facture', 'reçu', 'recu', 'justificatif', 'evp-fac'],
                'rep'  => "Une **facture** est générée automatiquement après chaque paiement. Elle porte un numéro unique au format **EVP-FAC-XXX-XX**. Vous pouvez l'imprimer directement depuis la page de facture."
            ],
            // Sécurité / fraude
            [
                'mots' => ['sécurité', 'securite', 'fraude', 'falsifier', 'copier', 'dupliquer'],
                'rep'  => "EventPass garantit la sécurité des billets grâce à :\n- QR code **unique** par billet (hash SHA-256)\n- Scan **une seule fois** — le double scan est bloqué\n- Billet marqué **'Déjà distribué'** après envoi\n- Impossible de falsifier ou dupliquer un billet valide."
            ],
            // Bonjour / salutation
            [
                'mots' => ['bonjour', 'bonsoir', 'salut', 'hello', 'hi', 'hey'],
                'rep'  => "Bonjour ! 👋 Je suis l'assistant EventPass. Je peux vous aider avec :\n- 🎟️ Créer et gérer vos billets\n- 💳 Paiement (1 500 FCFA/billet)\n- 📷 Scanner les QR codes\n- 📊 Consulter les analytics\n- 🔧 Résoudre vos problèmes\n\nQue puis-je faire pour vous ?"
            ],
            // Merci
            [
                'mots' => ['merci', 'thanks', 'thank you', 'parfait', 'super', 'excellent'],
                'rep'  => "Avec plaisir ! 😊 N'hésitez pas si vous avez d'autres questions sur EventPass. Bonne organisation d'événement !"
            ],
        ];

        foreach ($reponses as $item) {
            foreach ($item['mots'] as $mot) {
                if (str_contains($msg, $mot)) {
                    return $item['rep'];
                }
            }
        }

        // Réponse par défaut enrichie
        return "Je suis l'assistant EventPass 🎟️\n\nJe peux vous aider avec :\n- **Créer un événement** et générer des billets (1 500 FCFA/billet)\n- **Distribuer** vos billets par WhatsApp, Email ou SMS\n- **Scanner** les QR codes à l'entrée\n- **Analytics** : taux de présence en temps réel\n- **Service client** pour tout problème\n\nPosez-moi votre question !";
    }
}

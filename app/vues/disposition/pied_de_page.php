<?php
// ============================================================
// EVENTPASS v2 — Pied de page global
// Fichier : app/vues/disposition/pied_de_page.php
// ============================================================
?>
</main>

<footer class="ep-footer">
    <div class="ep-footer-vague">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z" fill="var(--ep-bleu-fonce)" />
        </svg>
    </div>

    <div class="ep-footer-corps">
        <div class="container">
            <div class="row gy-4">

                <!-- Colonne 1 : Logo + description -->
                <div class="col-lg-4 col-md-6">
                    <div class="ep-footer-logo mb-3">
                        <span class="ep-logo-event">Event</span><span class="ep-logo-pass">Pass</span>
                    </div>
                    <p class="ep-footer-desc">
                        <?= t('footer_desc') ?>
                    </p>
                    <div class="ep-footer-reseaux">
                        <a href="#" class="ep-reseau-lien" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="ep-reseau-lien" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="ep-reseau-lien" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="ep-reseau-lien" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>

                <!-- Colonne 2 : Liens rapides -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="ep-footer-titre"><?= t('footer_navigation') ?></h6>
                    <ul class="ep-footer-liste">
                        <li><a href="<?= URL_BASE ?>"><i class="fa-solid fa-chevron-right"></i> <?= t('accueil') ?></a></li>
                        <li><a href="<?= URL_BASE ?>/auth/inscription"><i class="fa-solid fa-chevron-right"></i> <?= t('inscription') ?></a></li>
                        <li><a href="<?= URL_BASE ?>/auth/connexion"><i class="fa-solid fa-chevron-right"></i> <?= t('connexion') ?></a></li>
                        <li><a href="<?= URL_BASE ?>/evenement/liste"><i class="fa-solid fa-chevron-right"></i> <?= t('evenements') ?></a></li>
                    </ul>
                </div>

                <!-- Colonne 3 : Fonctionnalités -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="ep-footer-titre"><?= t('footer_fonctionnalites') ?></h6>
                    <ul class="ep-footer-liste">
                        <li><a href="<?= URL_BASE ?>/paiement/formulaire"><i class="fa-solid fa-chevron-right"></i> <?= t('creer_evenement') ?></a></li>
                        <li><a href="<?= URL_BASE ?>/billet/scanner"><i class="fa-solid fa-chevron-right"></i> <?= t('footer_scanner_qr') ?></a></li>
                        <li><a href="<?= URL_BASE ?>/support/index"><i class="fa-solid fa-chevron-right"></i> <?= t('service_client') ?></a></li>
                        <li><a href="<?= URL_BASE ?>/legal/politique"><i class="fa-solid fa-chevron-right"></i> <?= t('politique') ?></a></li>
                        <li><a href="<?= URL_BASE ?>/legal/cgu"><i class="fa-solid fa-chevron-right"></i> <?= t('cgu') ?></a></li>
                    </ul>
                </div>

                <!-- Colonne 4 : Contact -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="ep-footer-titre"><?= t('footer_contact') ?></h6>
                    <ul class="ep-footer-contact">
                        <li><i class="fa-solid fa-location-dot"></i><span>Yaoundé, Cameroun</span></li>
                        <li><i class="fa-brands fa-whatsapp"></i><span>+237 659 38 36 24</span></li>
                        <li><i class="fa-solid fa-envelope"></i><span>contact@eventpass.cm</span></li>
                    </ul>
                    <div class="ep-footer-prix mt-3">
                        <i class="fa-solid fa-ticket"></i>
                        <span><?= t('footer_billet_prix') ?> <strong><?= number_format(PRIX_BILLET, 0, ',', ' ') ?> FCFA</strong></span>
                    </div>
                </div>

            </div>

            <hr class="ep-footer-hr">

            <div class="ep-footer-bas d-flex flex-wrap justify-content-between align-items-center gap-2">
                <p class="mb-0">&copy; <?= date('Y') ?> <strong>EventPass</strong> — <?= t('footer_droits') ?></p>
                <p class="mb-0 ep-footer-slogan">
                    <i class="fa-solid fa-shield-check"></i>
                    <?= t('footer_securise') ?>
                </p>
            </div>

        </div>
    </div>
</footer>

<!-- Bootstrap JS local -->
<script src="<?= URL_BASE ?>/public/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- JS principal -->
<script src="<?= URL_BASE ?>/public/js/principal.js"></script>

<script>
    // ---- Mode nuit ----
    function toggleModeNuit() {
        const html = document.documentElement;
        const icone = document.getElementById('iconeModeNuit');
        const actif = html.classList.toggle('mode-nuit');
        localStorage.setItem('ep_mode_nuit', actif ? '1' : '0');
        if (icone) {
            icone.className = actif ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        }
    }

    // Mettre à jour l'icône au chargement
    document.addEventListener('DOMContentLoaded', function() {
        const icone = document.getElementById('iconeModeNuit');
        if (icone && localStorage.getItem('ep_mode_nuit') === '1') {
            icone.className = 'fa-solid fa-sun';
        }
    });
</script>

<!-- ============================================================
     CHATBOT FLOTTANT
     ============================================================ -->
<div id="chatbotBouton" class="ep-chatbot-bouton" onclick="toggleChatbot()" title="Assistant EventPass">
    <i class="fa-solid fa-robot"></i>
    <span class="ep-chatbot-badge" id="chatbotBadge" style="display:none">1</span>
</div>

<div id="chatbotFenetre" class="ep-chatbot-fenetre" style="display:none;">
    <div class="ep-chatbot-entete">
        <div class="ep-chatbot-entete-info">
            <i class="fa-solid fa-robot"></i>
            <span><?= t('chatbot_titre') ?></span>
        </div>
        <button onclick="toggleChatbot()" class="ep-chatbot-fermer">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div class="ep-chatbot-messages" id="chatbotMessages">
        <div class="ep-chatbot-msg bot">
            <div class="ep-chatbot-avatar"><i class="fa-solid fa-robot"></i></div>
            <div class="ep-chatbot-bulle"><?= t('chatbot_bienvenue') ?></div>
        </div>
    </div>
    <div class="ep-chatbot-saisie">
        <input type="text"
            id="chatbotInput"
            class="ep-chatbot-input"
            placeholder="<?= t('chatbot_placeholder') ?>"
            onkeypress="if(event.key==='Enter') envoyerMessageChatbot()">
        <button onclick="envoyerMessageChatbot()" class="ep-chatbot-btn-envoyer" title="<?= t('chatbot_envoyer') ?>">
            <i class="fa-solid fa-paper-plane"></i>
        </button>
    </div>
</div>

<script>
    function toggleChatbot() {
        const fenetre = document.getElementById('chatbotFenetre');
        const badge = document.getElementById('chatbotBadge');
        fenetre.style.display = fenetre.style.display === 'none' ? 'flex' : 'none';
        badge.style.display = 'none';
        if (fenetre.style.display === 'flex') {
            document.getElementById('chatbotInput').focus();
            scrollChatbot();
        }
    }

    function scrollChatbot() {
        const msgs = document.getElementById('chatbotMessages');
        msgs.scrollTop = msgs.scrollHeight;
    }

    function ajouterMessage(texte, type) {
        const msgs = document.getElementById('chatbotMessages');
        const div = document.createElement('div');
        div.className = 'ep-chatbot-msg ' + type;
        // Convertir le markdown basique en HTML
        const html = texte
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
        if (type === 'bot') {
            div.innerHTML = '<div class="ep-chatbot-avatar"><i class="fa-solid fa-robot"></i></div>' +
                '<div class="ep-chatbot-bulle">' + html + '</div>';
        } else {
            div.innerHTML = '<div class="ep-chatbot-bulle">' + html + '</div>' +
                '<div class="ep-chatbot-avatar user"><i class="fa-solid fa-user"></i></div>';
        }
        msgs.appendChild(div);
        scrollChatbot();
    }

    // Historique de conversation pour le contexte
    const historiqueChat = [];

    function envoyerMessageChatbot() {
        const input = document.getElementById('chatbotInput');
        const message = input.value.trim();
        if (!message) return;

        ajouterMessage(message, 'user');
        historiqueChat.push({
            role: 'user',
            content: message
        });
        input.value = '';

        // Indicateur de chargement
        const msgs = document.getElementById('chatbotMessages');
        const loading = document.createElement('div');
        loading.className = 'ep-chatbot-msg bot';
        loading.id = 'chatbotLoading';
        loading.innerHTML = '<div class="ep-chatbot-avatar"><i class="fa-solid fa-robot"></i></div>' +
            '<div class="ep-chatbot-bulle ep-chatbot-loading"><span></span><span></span><span></span></div>';
        msgs.appendChild(loading);
        scrollChatbot();

        fetch(urlBase + '/chatbot/repondre', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    message: message,
                    historique: historiqueChat.slice(-6) // Garder les 6 derniers échanges
                })
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('chatbotLoading')?.remove();
                const reponse = data.reponse || data.erreur || 'Désolé, une erreur est survenue.';
                ajouterMessage(reponse, 'bot');
                historiqueChat.push({
                    role: 'assistant',
                    content: reponse
                });
                // Limiter l'historique à 20 messages
                if (historiqueChat.length > 20) historiqueChat.splice(0, 2);
            })
            .catch(() => {
                document.getElementById('chatbotLoading')?.remove();
                ajouterMessage('Désolé, je ne suis pas disponible pour le moment.', 'bot');
            });
    }
</script>

</body>

</html>
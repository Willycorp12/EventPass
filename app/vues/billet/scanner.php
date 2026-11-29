<?php
$titrePage = t('scanner');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="ep-page-entete text-center mb-4">
                    <h2><i class="fa-solid fa-qrcode"></i> <?= t('scanner') ?></h2>
                    <p class="ep-page-desc">Pointez la caméra vers le QR code du billet.</p>
                </div>

                <!-- Sélecteur d'événement -->
                <div class="ep-carte-formulaire mb-4">
                    <label class="ep-label mb-2">
                        <i class="fa-solid fa-calendar-star"></i>
                        Sélectionner l'événement en cours
                    </label>
                    <select id="selectionEvenement" class="ep-select" onchange="onEvenementChange()">
                        <option value="">-- Choisir un événement --</option>
                        <?php foreach ($evenements as $evt): ?>
                            <option value="<?= $evt['id_evenement'] ?>">
                                <?= htmlspecialchars($evt['nom_evenement']) ?>
                                — <?= date('d/m/Y', strtotime($evt['date_evenement'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="alerteEvenement" class="mt-2" style="display:none;color:#DC2626;font-size:0.85rem;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        Veuillez sélectionner un événement avant de démarrer le scan.
                    </div>
                    </select>
                </div>

                <!-- Zone de scan -->
                <div class="ep-scanner-zone">
                    <div class="ep-scanner-cadre" id="cadreScan">
                        <video id="videoScan" class="ep-scanner-video" autoplay muted playsinline></video>
                        <canvas id="canvasScan" style="display:none;"></canvas>
                        <div class="ep-scanner-overlay">
                            <div class="ep-scanner-coin tl"></div>
                            <div class="ep-scanner-coin tr"></div>
                            <div class="ep-scanner-coin bl"></div>
                            <div class="ep-scanner-coin br"></div>
                            <div class="ep-scanner-ligne" id="ligneScan"></div>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <button id="btnDemarrerScan" class="btn ep-btn-principal ep-btn-lg"
                            onclick="demarrerScan()">
                            <i class="fa-solid fa-camera"></i> Démarrer le scan
                        </button>
                        <button id="btnArreterScan" class="btn ep-btn-outline ep-btn-lg d-none"
                            onclick="arreterScan()">
                            <i class="fa-solid fa-stop"></i> Arrêter
                        </button>
                    </div>
                </div>

                <!-- Résultat du scan -->
                <div class="ep-scan-resultat d-none mt-4" id="resultatScan">
                    <div class="ep-resultat-icone" id="resultatIcone"></div>
                    <h5 class="ep-resultat-message" id="resultatMessage"></h5>
                    <p class="ep-resultat-detail" id="resultatDetail"></p>
                    <div class="ep-billets-restants" id="billetsRestants"></div>
                </div>

                <!-- Compteur en temps réel -->
                <div class="ep-compteur-scan mt-4" id="compteurScan" style="display:none">
                    <div class="ep-compteur-item">
                        <i class="fa-solid fa-circle-check" style="color:#16A34A"></i>
                        <span>Validés : <strong id="nbValides">0</strong></span>
                    </div>
                    <div class="ep-compteur-item">
                        <i class="fa-solid fa-ticket" style="color:var(--ep-bleu-vif)"></i>
                        <span>Restants : <strong id="nbRestants">—</strong></span>
                    </div>
                </div>

                <!-- Lien analytics -->
                <div class="text-center mt-4" id="lienAnalytics" style="display:none;">
                    <a href="#" id="btnAnalytics" class="btn ep-btn-outline">
                        <i class="fa-solid fa-chart-bar"></i> Voir les analytics
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- jsQR local — fonctionne sans internet -->
<script src="<?= URL_BASE ?>/public/js/jsQR.min.js"></script>
<script src="<?= URL_BASE ?>/public/js/scanner.js"></script>

<script>
    // Pré-sélectionner automatiquement si un seul événement
    document.addEventListener('DOMContentLoaded', function() {
        const sel = document.getElementById('selectionEvenement');
        if (sel.options.length === 2) { // 1 option vide + 1 événement
            sel.selectedIndex = 1;
            onEvenementChange();
        }
    });

    function onEvenementChange() {
        const id = document.getElementById('selectionEvenement').value;
        const btn = document.getElementById('btnDemarrerScan');
        const alerte = document.getElementById('alerteEvenement');
        const lien = document.getElementById('lienAnalytics');
        const btnAnalytics = document.getElementById('btnAnalytics');

        if (id) {
            btn.disabled = false;
            btn.style.opacity = '1';
            alerte.style.display = 'none';
            btnAnalytics.href = '<?= URL_BASE ?>/analytics/index/' + id;
            lien.style.display = 'block';
        } else {
            btn.disabled = true;
            btn.style.opacity = '0.5';
            alerte.style.display = 'block';
            lien.style.display = 'none';
        }
    }

    // Initialiser au chargement
    document.addEventListener('DOMContentLoaded', onEvenementChange);
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
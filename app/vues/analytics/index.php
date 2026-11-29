<?php
$titrePage = t('analytics_titre') . ' — ' . htmlspecialchars($evenement['nom_evenement']);
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">

        <!-- En-tête -->
        <div class="ep-page-entete mb-4">
            <div>
                <a href="<?= URL_BASE ?>/createur/index" class="ep-lien-retour">
                    <i class="fa-solid fa-arrow-left"></i> Retour
                </a>
                <h2 class="mt-2">
                    <i class="fa-solid fa-chart-bar"></i>
                    <?= t('analytics_titre') ?> — <?= htmlspecialchars($evenement['nom_evenement']) ?>
                </h2>
                <p class="ep-page-desc">
                    <?= date('d/m/Y', strtotime($evenement['date_evenement'])) ?>
                    à <?= substr($evenement['heure'], 0, 5) ?>
                    — <?= htmlspecialchars($evenement['lieu']) ?>
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= URL_BASE ?>/analytics/exporterCsv/<?= $evenement['id_evenement'] ?>"
                    class="btn ep-btn-outline">
                    <i class="fa-solid fa-file-csv"></i> <?= t('exporter_excel') ?>
                </a>
                <a href="<?= URL_BASE ?>/billet/scanner?evenement=<?= $evenement['id_evenement'] ?>"
                    class="btn ep-btn-principal">
                    <i class="fa-solid fa-qrcode"></i> Scanner
                </a>
            </div>
        </div>

        <!-- Statistiques principales -->
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-bleu">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-ticket"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $totalBillets ?></div>
                    <div class="ep-stat-carte-label">Total billets</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-vert">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-users"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $billetsPresents ?></div>
                    <div class="ep-stat-carte-label">Présents</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-orange">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-clock"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $billetsValides ?></div>
                    <div class="ep-stat-carte-label">Non scannés</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="ep-stat-carte ep-stat-violet">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-percent"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $tauxPresence ?>%</div>
                    <div class="ep-stat-carte-label">Taux de présence</div>
                </div>
            </div>
        </div>

        <div class="row g-4">

            <!-- Graphique présence -->
            <div class="col-lg-7">
                <div class="ep-carte-formulaire">
                    <h6 class="mb-3"><i class="fa-solid fa-chart-line"></i> Scans par heure</h6>
                    <canvas id="graphiqueHeure" height="200"></canvas>
                </div>
            </div>

            <!-- Jauge taux de présence -->
            <div class="col-lg-5">
                <div class="ep-carte-formulaire text-center">
                    <h6 class="mb-3"><i class="fa-solid fa-gauge-high"></i> <?= t('presence_temps_reel') ?></h6>
                    <canvas id="graphiqueJauge" height="200"></canvas>
                    <div class="ep-taux-texte mt-2">
                        <strong><?= $billetsPresents ?></strong> / <?= $totalBillets ?> présents
                    </div>
                    <div class="ep-barre-presence mt-3">
                        <div class="ep-barre-presence-remplie" style="width:<?= $tauxPresence ?>%"></div>
                    </div>
                    <small class="text-muted"><?= $tauxPresence ?>% de taux de présence</small>

                    <!-- Rafraîchissement auto -->
                    <div class="mt-3">
                        <button onclick="rafraichirTempsReel()" class="btn ep-btn-outline btn-sm">
                            <i class="fa-solid fa-rotate"></i> Actualiser
                        </button>
                        <label class="ms-2">
                            <input type="checkbox" id="autoRefresh" onchange="toggleAutoRefresh(this)">
                            Auto (30s)
                        </label>
                    </div>
                </div>
            </div>

            <!-- Liste des présents -->
            <div class="col-12">
                <div class="ep-carte-formulaire">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6><i class="fa-solid fa-list-check"></i> <?= t('liste_presents') ?></h6>
                        <span class="ep-section-badge"><?= count($presents) ?> présents</span>
                    </div>

                    <?php if (empty($presents)): ?>
                        <div class="ep-vide text-center py-4">
                            <i class="fa-solid fa-users-slash fa-2x mb-2" style="color:var(--ep-bleu-pale)"></i>
                            <p style="color:var(--ep-gris)">Aucun billet scanné pour le moment.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table ep-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nom de l'invité</th>
                                        <th>Email</th>
                                        <th>Statut</th>
                                        <th>Heure de scan</th>
                                    </tr>
                                </thead>
                                <tbody id="tablePresents">
                                    <?php foreach ($presents as $i => $billet): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td>
                                                <?php if ($billet['nom_invite']): ?>
                                                    <strong><?= htmlspecialchars($billet['nom_invite']) ?></strong>
                                                <?php else: ?>
                                                    <span class="text-muted">Invité #<?= $billet['id_billet'] ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($billet['email_invite'] ?? '—') ?></td>
                                            <td>
                                                <span class="ep-statut-badge ep-statut-<?= $billet['statut'] ?>">
                                                    <?= $billet['statut'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?= $billet['date_scan']
                                                    ? date('H:i:s', strtotime($billet['date_scan']))
                                                    : '—' ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Chart.js local -->
<script src="<?= URL_BASE ?>/public/js/chart.min.js"></script>
<script>
    const idEvenement = <?= $evenement['id_evenement'] ?>;
    const statsHeure = <?= json_encode($statsParHeure ?? []) ?>;

    // Graphique scans par heure
    const heures = statsHeure.map(s => s.heure + 'h');
    const nbScans = statsHeure.map(s => parseInt(s.nb));

    new Chart(document.getElementById('graphiqueHeure'), {
        type: 'bar',
        data: {
            labels: heures.length ? heures : ['Aucune donnée'],
            datasets: [{
                label: 'Billets scannés',
                data: nbScans.length ? nbScans : [0],
                backgroundColor: 'rgba(0, 102, 255, 0.7)',
                borderColor: '#0066FF',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Graphique jauge (doughnut)
    new Chart(document.getElementById('graphiqueJauge'), {
        type: 'doughnut',
        data: {
            labels: ['Présents', 'Absents'],
            datasets: [{
                data: [<?= $billetsPresents ?>, <?= max(0, $totalBillets - $billetsPresents) ?>],
                backgroundColor: ['#16a34a', '#e5e7eb'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.label + ': ' + ctx.raw
                    }
                }
            }
        }
    });

    // Rafraîchissement temps réel
    let autoRefreshInterval = null;

    function rafraichirTempsReel() {
        fetch(urlBase + '/analytics/tempsReel/' + idEvenement)
            .then(r => r.json())
            .then(data => {
                // Mettre à jour les stats
                document.querySelector('.ep-taux-texte strong').textContent = data.presents;
                document.querySelector('.ep-barre-presence-remplie').style.width = data.taux + '%';
            })
            .catch(console.error);
    }

    function toggleAutoRefresh(cb) {
        if (cb.checked) {
            autoRefreshInterval = setInterval(rafraichirTempsReel, 30000);
        } else {
            clearInterval(autoRefreshInterval);
        }
    }
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
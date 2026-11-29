<?php
// Variables injectées par ControleurAdmin::index()

/** @var array $stats */
/** @var array $utilisateurs */
/** @var array $evenements */
/** @var array $resultats */

$titrePage = t('administration');
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container-fluid px-4">

        <!-- En-tête -->
        <div class="ep-dashboard-entete mb-4">
            <div>
                <h2><i class="fa-solid fa-shield-halved"></i> <?= t('administration') ?></h2>
                <p class="ep-page-desc"><?= t('admin_desc') ?></p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= URL_BASE ?>/support/adminListe" class="btn ep-btn-outline">
                    <i class="fa-solid fa-headset"></i> <?= t('service_client') ?>
                    <?php if (($stats['messages_ouverts'] ?? 0) > 0): ?>
                        <span class="ep-compteur-badge"><?= $stats['messages_ouverts'] ?></span>
                    <?php endif; ?>
                </a>
                <button class="btn ep-btn-principal" data-bs-toggle="modal" data-bs-target="#modalAjouterUtilisateur">
                    <i class="fa-solid fa-user-plus"></i> <?= t('ajouter_utilisateur') ?>
                </button>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row g-3 mb-4">
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="ep-stat-carte ep-stat-bleu">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-users"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $stats['total_utilisateurs'] ?></div>
                    <div class="ep-stat-carte-label"><?= t('stat_utilisateurs') ?></div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="ep-stat-carte ep-stat-vert">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-calendar-star"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $stats['total_evenements'] ?></div>
                    <div class="ep-stat-carte-label"><?= t('stat_evenements') ?></div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="ep-stat-carte ep-stat-orange">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-ticket"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $stats['total_billets'] ?></div>
                    <div class="ep-stat-carte-label"><?= t('stat_billets') ?></div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="ep-stat-carte ep-stat-violet">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-coins"></i></div>
                    <div class="ep-stat-carte-valeur"><?= number_format($stats['total_paiements'], 0, ',', ' ') ?></div>
                    <div class="ep-stat-carte-label">FCFA</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="ep-stat-carte ep-stat-bleu">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $stats['total_createurs'] ?></div>
                    <div class="ep-stat-carte-label"><?= t('stat_createurs') ?></div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-sm-6">
                <div class="ep-stat-carte ep-stat-orange">
                    <div class="ep-stat-carte-icone"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="ep-stat-carte-valeur"><?= $stats['total_agents'] ?></div>
                    <div class="ep-stat-carte-label"><?= t('stat_agents') ?></div>
                </div>
            </div>
        </div>

        <!-- Recherche -->
        <div class="ep-carte-formulaire mb-4">
            <form action="<?= URL_BASE ?>/admin/rechercher" method="GET" class="d-flex gap-2 flex-wrap">
                <select name="type" class="ep-select" style="width:auto;">
                    <option value="utilisateur" <?= ($_GET['type'] ?? '') === 'utilisateur' ? 'selected' : '' ?>><?= t('type_utilisateurs') ?></option>
                    <option value="evenement" <?= ($_GET['type'] ?? '') === 'evenement'   ? 'selected' : '' ?>><?= t('type_evenements') ?></option>
                </select>
                <input type="text" name="q" class="ep-input" style="flex:1;min-width:200px;"
                    placeholder="<?= t('rechercher_placeholder') ?>"
                    value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                <button type="submit" class="btn ep-btn-principal">
                    <i class="fa-solid fa-magnifying-glass"></i> <?= t('rechercher') ?>
                </button>
                <?php if (!empty($_GET['q'])): ?>
                    <a href="<?= URL_BASE ?>/admin/index" class="btn ep-btn-outline">
                        <i class="fa-solid fa-xmark"></i> <?= t('effacer') ?>
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Résultats de recherche -->
        <?php if (!empty($resultats)): ?>
            <div class="ep-carte-formulaire mb-4">
                <h6 class="mb-3">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <?= t('resultats_pour') ?> "<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                    <span class="ep-compteur-badge"><?= count($resultats) ?></span>
                </h6>
                <div class="table-responsive">
                    <table class="table ep-table">
                        <thead>
                            <tr>
                                <?php if (($_GET['type'] ?? '') === 'evenement'): ?>
                                    <th><?= t('col_evenement') ?></th>
                                    <th><?= t('col_lieu') ?></th>
                                    <th><?= t('col_date') ?></th>
                                    <th><?= t('col_createur') ?></th>
                                    <th><?= t('col_actions') ?></th>
                                <?php else: ?>
                                    <th><?= t('col_utilisateur') ?></th>
                                    <th><?= t('col_email') ?></th>
                                    <th><?= t('col_role') ?></th>
                                    <th><?= t('col_inscription') ?></th>
                                    <th><?= t('col_actions') ?></th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultats as $r): ?>
                                <tr>
                                    <?php if (($_GET['type'] ?? '') === 'evenement'): ?>
                                        <td><?= htmlspecialchars($r['nom_evenement']) ?></td>
                                        <td><?= htmlspecialchars($r['lieu']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($r['date_evenement'])) ?></td>
                                        <td><?= htmlspecialchars($r['nom_createur']) ?></td>
                                        <td>
                                            <a href="<?= URL_BASE ?>/admin/supprimerEvenement/<?= $r['id_evenement'] ?>"
                                                class="btn ep-btn-danger btn-sm"
                                                onclick="return confirm('<?= t('supprimer_evenement_confirm') ?>')">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    <?php else: ?>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="ep-avatar-mini"><?= strtoupper(substr($r['nom'], 0, 1)) ?></div>
                                                <?= htmlspecialchars($r['nom']) ?>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($r['email']) ?></td>
                                        <td><span class="ep-role-badge ep-role-<?= $r['role'] ?>"><?= $r['role'] ?></span></td>
                                        <td><?= date('d/m/Y', strtotime($r['date_inscription'])) ?></td>
                                        <td>
                                            <a href="<?= URL_BASE ?>/admin/supprimerUtilisateur/<?= $r['id_personne'] ?>"
                                                class="btn ep-btn-danger btn-sm"
                                                onclick="return confirm('<?= t('supprimer_utilisateur_confirm') ?>')">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4">

            <!-- Utilisateurs -->
            <div class="col-lg-7">
                <div class="ep-carte-formulaire">
                    <h6 class="mb-3">
                        <i class="fa-solid fa-users"></i> <?= t('stat_utilisateurs') ?>
                        <span class="ep-compteur-badge"><?= count($utilisateurs) ?></span>
                    </h6>
                    <div class="table-responsive">
                        <table class="table ep-table">
                            <thead>
                                <tr>
                                    <th><?= t('col_utilisateur') ?></th>
                                    <th><?= t('col_email') ?></th>
                                    <th><?= t('col_role') ?></th>
                                    <th><?= t('col_date') ?></th>
                                    <th><?= t('col_actions') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($utilisateurs as $u): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="ep-avatar-mini"><?= strtoupper(substr($u['nom'], 0, 1)) ?></div>
                                                <div>
                                                    <div><?= htmlspecialchars($u['nom']) ?></div>
                                                    <small style="color:var(--ep-gris)">@<?= htmlspecialchars($u['nom_utilisateur']) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
                                        <td><span class="ep-role-badge ep-role-<?= $u['role'] ?>"><?= $u['role'] ?></span></td>
                                        <td><?= date('d/m/Y', strtotime($u['date_inscription'])) ?></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button class="btn ep-btn-outline btn-sm"
                                                    onclick="ouvrirModalModifier(<?= htmlspecialchars(json_encode($u)) ?>)">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>
                                                <?php if ($u['id_personne'] !== $_SESSION['utilisateur']['id_personne']): ?>
                                                    <a href="<?= URL_BASE ?>/admin/supprimerUtilisateur/<?= $u['id_personne'] ?>"
                                                        class="btn ep-btn-danger btn-sm"
                                                        onclick="return confirm('<?= t('supprimer_utilisateur_confirm') ?>')">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Événements -->
            <div class="col-lg-5">
                <div class="ep-carte-formulaire">
                    <h6 class="mb-3">
                        <i class="fa-solid fa-calendar-star"></i> <?= t('stat_evenements') ?>
                        <span class="ep-compteur-badge"><?= count($evenements) ?></span>
                    </h6>
                    <?php if (empty($evenements)): ?>
                        <div class="ep-vide text-center py-4">
                            <i class="fa-solid fa-calendar-xmark fa-2x mb-2" style="color:var(--ep-bleu-pale)"></i>
                            <p style="color:var(--ep-gris)"><?= t('aucun_evenement_admin') ?></p>
                        </div>
                    <?php else: ?>
                        <div class="ep-liste-evenements">
                            <?php foreach (array_slice($evenements, 0, 10) as $evt): ?>
                                <div class="ep-evt-ligne">
                                    <div class="ep-evt-ligne-info">
                                        <strong><?= htmlspecialchars($evt['nom_evenement']) ?></strong>
                                        <small>
                                            <?= date('d/m/Y', strtotime($evt['date_evenement'])) ?>
                                            — <?= htmlspecialchars($evt['nom_createur']) ?>
                                        </small>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a href="<?= URL_BASE ?>/analytics/index/<?= $evt['id_evenement'] ?>"
                                            class="btn ep-btn-outline btn-sm">
                                            <i class="fa-solid fa-chart-bar"></i>
                                        </a>
                                        <a href="<?= URL_BASE ?>/admin/supprimerEvenement/<?= $evt['id_evenement'] ?>"
                                            class="btn ep-btn-danger btn-sm"
                                            onclick="return confirm('<?= t('supprimer_evenement_confirm') ?>')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Modal Ajouter Utilisateur -->
<div class="modal fade" id="modalAjouterUtilisateur" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content ep-modal">
            <div class="modal-header ep-modal-entete">
                <h5 class="modal-title"><i class="fa-solid fa-user-plus"></i> <?= t('ajouter_utilisateur') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= URL_BASE ?>/admin/ajouterUtilisateur" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="ep-label"><?= t('label_nom_complet') ?></label>
                            <input type="text" name="nom" class="ep-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label"><?= t('label_email_gmail') ?></label>
                            <input type="email" name="email" class="ep-input" placeholder="@gmail.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label"><?= t('label_telephone') ?></label>
                            <input type="tel" name="telephone" class="ep-input">
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label"><?= t('label_nom_utilisateur') ?></label>
                            <input type="text" name="nom_utilisateur" class="ep-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label"><?= t('label_role') ?></label>
                            <select name="role" class="ep-select">
                                <option value="visiteur"><?= t('role_visiteur') ?></option>
                                <option value="createur"><?= t('role_createur') ?></option>
                                <option value="agent_securite"><?= t('role_agent') ?></option>
                                <option value="admin"><?= t('role_admin') ?></option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="ep-label"><?= t('label_mot_de_passe') ?></label>
                            <input type="password" name="mot_de_passe" class="ep-input"
                                placeholder="<?= t('label_min_6') ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn ep-btn-outline" data-bs-dismiss="modal"><?= t('btn_annuler') ?></button>
                    <button type="submit" class="btn ep-btn-principal">
                        <i class="fa-solid fa-user-plus"></i> <?= t('btn_ajouter') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Modifier Utilisateur -->
<div class="modal fade" id="modalModifierUtilisateur" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content ep-modal">
            <div class="modal-header ep-modal-entete">
                <h5 class="modal-title"><i class="fa-solid fa-pen"></i> <?= t('modifier_utilisateur') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formModifier" action="" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="ep-label"><?= t('label_nom_complet') ?></label>
                            <input type="text" name="nom" id="modNom" class="ep-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label"><?= t('col_email') ?></label>
                            <input type="email" name="email" id="modEmail" class="ep-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label"><?= t('label_telephone') ?></label>
                            <input type="tel" name="telephone" id="modTelephone" class="ep-input">
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label"><?= t('label_nom_utilisateur') ?></label>
                            <input type="text" name="nom_utilisateur" id="modNomUtilisateur" class="ep-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label"><?= t('label_role') ?></label>
                            <select name="role" id="modRole" class="ep-select">
                                <option value="visiteur"><?= t('role_visiteur') ?></option>
                                <option value="createur"><?= t('role_createur') ?></option>
                                <option value="agent_securite"><?= t('role_agent') ?></option>
                                <option value="admin"><?= t('role_admin') ?></option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn ep-btn-outline" data-bs-dismiss="modal"><?= t('btn_annuler') ?></button>
                    <button type="submit" class="btn ep-btn-principal">
                        <i class="fa-solid fa-floppy-disk"></i> <?= t('btn_enregistrer') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function ouvrirModalModifier(utilisateur) {
        document.getElementById('modNom').value = utilisateur.nom;
        document.getElementById('modEmail').value = utilisateur.email;
        document.getElementById('modTelephone').value = utilisateur.telephone || '';
        document.getElementById('modNomUtilisateur').value = utilisateur.nom_utilisateur;
        document.getElementById('modRole').value = utilisateur.role;
        document.getElementById('formModifier').action = '<?= URL_BASE ?>/admin/modifierUtilisateur/' + utilisateur.id_personne;
        new bootstrap.Modal(document.getElementById('modalModifierUtilisateur')).show();
    }
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
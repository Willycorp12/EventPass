<?php
$titrePage = 'Administration';
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container-fluid px-4">
        <div class="ep-dashboard-entete mb-4">
            <div>
                <h2><i class="fa-solid fa-shield-halved"></i> Tableau de bord administrateur</h2>
                <p class="ep-page-desc">Vue globale des utilisateurs, événements, ventes et opérations.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= URL_BASE ?>/support/adminListe" class="btn ep-btn-outline">
                    <i class="fa-solid fa-headset"></i> Support
                    <?php if (($stats['messages_ouverts'] ?? 0) > 0): ?>
                        <span class="ep-compteur-badge"><?= $stats['messages_ouverts'] ?></span>
                    <?php endif; ?>
                </a>
                <button class="btn ep-btn-principal" data-bs-toggle="modal" data-bs-target="#modalAjouterUtilisateur">
                    <i class="fa-solid fa-user-plus"></i> Ajouter un utilisateur
                </button>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <?php
            $cartes = [
                ['users', 'fa-users', 'Utilisateurs', $stats['total_utilisateurs']],
                ['calendar', 'fa-calendar-star', 'Événements', $stats['total_evenements']],
                ['ticket', 'fa-ticket', 'Billets', $stats['total_billets']],
                ['reservation', 'fa-bag-shopping', 'Réservations', $stats['total_reservations']],
                ['sales', 'fa-coins', 'Ventes FCFA', number_format($stats['total_ventes'], 0, ',', ' ')],
                ['creators', 'fa-wand-magic-sparkles', 'Créateurs', $stats['total_createurs']],
                ['agents', 'fa-shield-halved', 'Agents', $stats['total_agents']],
                ['support', 'fa-headset', 'Support ouvert', $stats['messages_ouverts']],
            ];
            foreach ($cartes as [$classe, $icone, $label, $valeur]): ?>
                <div class="col-xl-3 col-md-4 col-sm-6">
                    <div class="ep-stat-carte ep-stat-bleu">
                        <div class="ep-stat-carte-icone"><i class="fa-solid <?= $icone ?>"></i></div>
                        <div class="ep-stat-carte-valeur"><?= $valeur ?></div>
                        <div class="ep-stat-carte-label"><?= $label ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="ep-carte-formulaire mb-4">
            <form action="<?= URL_BASE ?>/admin/rechercher" method="GET" class="d-flex gap-2 flex-wrap">
                <select name="type" class="ep-select" style="width:auto;">
                    <option value="utilisateur" <?= ($_GET['type'] ?? '') === 'utilisateur' ? 'selected' : '' ?>>Utilisateurs</option>
                    <option value="evenement" <?= ($_GET['type'] ?? '') === 'evenement' ? 'selected' : '' ?>>Événements</option>
                </select>
                <input type="text" name="q" class="ep-input" style="flex:1;min-width:200px;"
                    value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Rechercher...">
                <button type="submit" class="btn ep-btn-principal">
                    <i class="fa-solid fa-magnifying-glass"></i> Rechercher
                </button>
            </form>
        </div>

        <?php if (!empty($resultats)): ?>
            <div class="ep-carte-formulaire mb-4">
                <h6><?= count($resultats) ?> résultat(s)</h6>
                <div class="table-responsive">
                    <table class="table ep-table">
                        <thead><tr><th>Nom</th><th>Contact</th><th>Rôle / lieu</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($resultats as $r): ?>
                                <tr>
                                    <?php if (($_GET['type'] ?? '') === 'evenement'): ?>
                                        <td><?= htmlspecialchars($r['nom_evenement']) ?></td>
                                        <td><?= htmlspecialchars($r['lieu']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($r['date_evenement'])) ?></td>
                                        <td>
                                            <a href="<?= URL_BASE ?>/admin/supprimerEvenement/<?= $r['id_evenement'] ?>"
                                                class="btn ep-btn-danger btn-sm">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    <?php else: ?>
                                        <td><?= htmlspecialchars(trim(($r['prenom'] ?? '') . ' ' . $r['nom'])) ?></td>
                                        <td><?= htmlspecialchars($r['email'] ?: $r['telephone']) ?></td>
                                        <td><span class="ep-role-badge"><?= htmlspecialchars($r['role']) ?></span></td>
                                        <td>
                                            <a href="<?= URL_BASE ?>/admin/supprimerUtilisateur/<?= $r['id_personne'] ?>"
                                                class="btn ep-btn-danger btn-sm">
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
            <div class="col-lg-7">
                <div class="ep-carte-formulaire">
                    <h6 class="mb-3"><i class="fa-solid fa-users"></i> Utilisateurs <span class="ep-compteur-badge"><?= count($utilisateurs) ?></span></h6>
                    <div class="table-responsive">
                        <table class="table ep-table">
                            <thead><tr><th>Utilisateur</th><th>Contact</th><th>Rôle</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach ($utilisateurs as $u): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars(trim(($u['prenom'] ?? '') . ' ' . $u['nom'])) ?></strong>
                                            <?php if (!empty($u['tranche_age'])): ?>
                                                <small class="d-block" style="color:var(--ep-gris)"><?= htmlspecialchars($u['tranche_age']) ?> ans</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($u['email'] ?: $u['telephone']) ?>
                                            <?php if (!empty($u['email']) && empty($u['email_verifie'])): ?>
                                                <small class="d-block text-danger">Email non vérifié</small>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="ep-role-badge"><?= htmlspecialchars($u['role']) ?></span></td>
                                        <td>
                                            <button class="btn ep-btn-outline btn-sm"
                                                onclick="ouvrirModalModifier(<?= htmlspecialchars(json_encode($u), ENT_QUOTES, 'UTF-8') ?>)">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <?php if ($u['id_personne'] !== $_SESSION['utilisateur']['id_personne']): ?>
                                                <a href="<?= URL_BASE ?>/admin/supprimerUtilisateur/<?= $u['id_personne'] ?>"
                                                    class="btn ep-btn-danger btn-sm"
                                                    onclick="return confirm('Supprimer cet utilisateur ?')">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="ep-carte-formulaire">
                    <h6 class="mb-3"><i class="fa-solid fa-bag-shopping"></i> Récentes réservations</h6>
                    <?php if (empty($reservations)): ?>
                        <p style="color:var(--ep-gris)">Aucune réservation.</p>
                    <?php else: ?>
                        <div class="ep-liste-evenements">
                            <?php foreach ($reservations as $reservation): ?>
                                <div class="ep-evt-ligne">
                                    <div class="ep-evt-ligne-info">
                                        <strong><?= htmlspecialchars($reservation['nom_client']) ?></strong>
                                        <small><?= htmlspecialchars($reservation['nom_evenement']) ?> — <?= $reservation['quantite'] ?> billet(s)</small>
                                    </div>
                                    <strong><?= number_format($reservation['montant_total'], 0, ',', ' ') ?> FCFA</strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="ep-carte-formulaire mt-4">
            <h6 class="mb-3"><i class="fa-solid fa-calendar-star"></i> Événements</h6>
            <div class="table-responsive">
                <table class="table ep-table">
                    <thead><tr><th>Événement</th><th>Date</th><th>Organisateur</th><th>Capacité</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($evenements as $evt): ?>
                            <tr>
                                <td><?= htmlspecialchars($evt['nom_evenement']) ?></td>
                                <td><?= date('d/m/Y', strtotime($evt['date_evenement'])) ?></td>
                                <td><?= htmlspecialchars($evt['nom_createur']) ?></td>
                                <td><?= (int)$evt['billets_vendus'] ?> / <?= (int)$evt['billets_vendus'] + (int)$evt['nombre_billets'] ?></td>
                                <td>
                                    <a href="<?= URL_BASE ?>/analytics/index/<?= $evt['id_evenement'] ?>" class="btn ep-btn-outline btn-sm">
                                        <i class="fa-solid fa-chart-bar"></i>
                                    </a>
                                    <a href="<?= URL_BASE ?>/admin/supprimerEvenement/<?= $evt['id_evenement'] ?>"
                                        class="btn ep-btn-danger btn-sm"
                                        onclick="return confirm('Supprimer cet événement ?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalAjouterUtilisateur" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content ep-modal">
            <div class="modal-header ep-modal-entete"><h5>Ajouter un utilisateur</h5></div>
            <form action="<?= URL_BASE ?>/admin/ajouterUtilisateur" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="ep-label">Prénom *</label><input type="text" name="prenom" class="ep-input" required></div>
                        <div class="col-md-6"><label class="ep-label">Nom *</label><input type="text" name="nom" class="ep-input" required></div>
                        <div class="col-md-6"><label class="ep-label">Email</label><input type="email" name="email" class="ep-input"></div>
                        <div class="col-md-6"><label class="ep-label">Téléphone</label><input type="tel" name="telephone" class="ep-input"></div>
                        <div class="col-md-6">
                            <label class="ep-label">Rôle</label>
                            <select name="role" class="ep-select">
                                <option value="visiteur">Visiteur</option>
                                <option value="createur">Créateur</option>
                                <option value="agent_securite">Agent sécurité</option>
                                <option value="admin">Administrateur</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="ep-label">Mot de passe *</label><input type="password" name="mot_de_passe" class="ep-input" minlength="8" required></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn ep-btn-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn ep-btn-principal">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalModifierUtilisateur" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content ep-modal">
            <div class="modal-header ep-modal-entete"><h5>Modifier l'utilisateur</h5></div>
            <form id="formModifier" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="ep-label">Prénom</label><input type="text" name="prenom" id="modPrenom" class="ep-input"></div>
                        <div class="col-md-6"><label class="ep-label">Nom</label><input type="text" name="nom" id="modNom" class="ep-input"></div>
                        <div class="col-md-6"><label class="ep-label">Email</label><input type="email" name="email" id="modEmail" class="ep-input"></div>
                        <div class="col-md-6"><label class="ep-label">Téléphone</label><input type="tel" name="telephone" id="modTelephone" class="ep-input"></div>
                        <div class="col-md-6">
                            <label class="ep-label">Rôle</label>
                            <select name="role" id="modRole" class="ep-select">
                                <option value="visiteur">Visiteur</option>
                                <option value="createur">Créateur</option>
                                <option value="agent_securite">Agent sécurité</option>
                                <option value="admin">Administrateur</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="ep-label">Tranche d'âge</label>
                            <select name="tranche_age" id="modTrancheAge" class="ep-select">
                                <option value="">Non renseignée</option>
                                <option value="18-24">18–24 ans</option>
                                <option value="25-34">25–34 ans</option>
                                <option value="35-44">35–44 ans</option>
                                <option value="45-54">45–54 ans</option>
                                <option value="55+">55 ans et plus</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn ep-btn-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn ep-btn-principal">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function ouvrirModalModifier(utilisateur) {
        document.getElementById('modPrenom').value = utilisateur.prenom || '';
        document.getElementById('modNom').value = utilisateur.nom || '';
        document.getElementById('modEmail').value = utilisateur.email || '';
        document.getElementById('modTelephone').value = utilisateur.telephone || '';
        document.getElementById('modRole').value = utilisateur.role;
        document.getElementById('modTrancheAge').value = utilisateur.tranche_age || '';
        document.getElementById('formModifier').action =
            '<?= URL_BASE ?>/admin/modifierUtilisateur/' + utilisateur.id_personne;
        new bootstrap.Modal(document.getElementById('modalModifierUtilisateur')).show();
    }
</script>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>

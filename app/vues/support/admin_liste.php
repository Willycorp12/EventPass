<?php
$titrePage = 'Messages Support — Admin';
require_once CHEMIN_RACINE . '/app/vues/disposition/entete.php';
?>

<section class="ep-section-page">
    <div class="container">

        <div class="ep-page-entete mb-4">
            <div>
                <a href="<?= URL_BASE ?>/admin/index" class="ep-lien-retour">
                    <i class="fa-solid fa-arrow-left"></i> Admin
                </a>
                <h2 class="mt-2"><i class="fa-solid fa-headset"></i> Messages Support</h2>
            </div>
        </div>

        <div class="ep-carte-formulaire">
            <?php if (empty($messages)): ?>
                <div class="ep-vide text-center py-5">
                    <i class="fa-solid fa-inbox fa-3x mb-3" style="color:var(--ep-bleu-pale)"></i>
                    <p>Aucun message de support.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table ep-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Utilisateur</th>
                                <th>Sujet</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td><?= $msg['id_message'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($msg['nom_utilisateur']) ?></strong><br>
                                        <small><?= htmlspecialchars($msg['email_utilisateur']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($msg['sujet']) ?></td>
                                    <td>
                                        <span class="ep-statut-badge ep-statut-<?= $msg['statut'] ?>">
                                            <?= $msg['statut'] ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($msg['date_envoi'])) ?></td>
                                    <td>
                                        <a href="<?= URL_BASE ?>/support/voir/<?= $msg['id_message'] ?>"
                                            class="btn ep-btn-principal btn-sm">
                                            <i class="fa-solid fa-eye"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require_once CHEMIN_RACINE . '/app/vues/disposition/pied_de_page.php'; ?>
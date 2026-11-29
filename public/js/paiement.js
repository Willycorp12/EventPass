// ============================================================
// EVENTPASS — JS formulaire paiement
// Fichier : public/js/paiement.js
// ============================================================

const PRIX_BILLET = 1000;

function calculerTotal() {
    const nombre = parseInt(document.getElementById('nombre_billets').value) || 0;
    const total  = nombre * PRIX_BILLET;

    document.getElementById('affNombreBillets').textContent = nombre;
    document.getElementById('affTotalPayer').textContent =
        total.toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('montantBouton').textContent =
        total.toLocaleString('fr-FR') + ' FCFA';
}

function changerNombre(delta) {
    const input = document.getElementById('nombre_billets');
    let val = parseInt(input.value) || 0;
    val = Math.max(1, val + delta);
    input.value = val;
    calculerTotal();
}

function afficherTelephone(mode) {
    const champ  = document.getElementById('champTelephone');
    const label  = document.getElementById('labelTelephone');
    const labels = {
        orange_money: 'Numéro Orange Money',
        mobile_money: 'Numéro Mobile Money (MTN)',
    };
    champ.classList.remove('d-none');
    label.innerHTML =
        '<i class="fa-solid fa-phone"></i> ' +
        (labels[mode] || 'Numéro de téléphone') +
        ' <span class="ep-requis">*</span>';
    document.getElementById('telephone').required = true;
    document.getElementById('telephone').focus();
}

// Init au chargement
document.addEventListener('DOMContentLoaded', calculerTotal);
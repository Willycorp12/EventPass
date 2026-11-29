// ============================================================
// EVENTPASS v2 — Scanner QR Code (jsQR)
// Fichier : public/js/scanner.js
// ============================================================

let streamVideo = null;
let animationFrame = null;
let nbValides = 0;
let scanEnCours = false;
let dernierQRCode = ""; // Mémoriser le dernier QR scanné pour éviter les doublons
let scanBloque = false; // Bloquer pendant l'affichage du résultat

// -------------------------------------------------------
// Démarrer le scan
// -------------------------------------------------------
async function demarrerScan() {
  const idEvenement = document.getElementById("selectionEvenement").value;

  if (!idEvenement) {
    afficherAlerte(
      "Veuillez sélectionner un événement avant de scanner.",
      "warning",
    );
    return;
  }

  try {
    streamVideo = await navigator.mediaDevices.getUserMedia({
      video: {
        facingMode: "environment",
        width: { ideal: 1280 },
        height: { ideal: 720 },
      },
    });

    const video = document.getElementById("videoScan");
    video.srcObject = streamVideo;
    video.play();

    document.getElementById("btnDemarrerScan").classList.add("d-none");
    document.getElementById("btnArreterScan").classList.remove("d-none");
    document.getElementById("ligneScan").style.display = "block";
    document.getElementById("compteurScan").style.display = "flex";

    scanEnCours = true;
    analyserFrame();
  } catch (err) {
    console.error("Erreur caméra :", err);
    afficherAlerte(
      "Impossible d'accéder à la caméra. Vérifiez les permissions du navigateur.",
      "danger",
    );
  }
}

// -------------------------------------------------------
// Arrêter le scan
// -------------------------------------------------------
function arreterScan() {
  scanEnCours = false;

  if (animationFrame) {
    cancelAnimationFrame(animationFrame);
    animationFrame = null;
  }

  if (streamVideo) {
    streamVideo.getTracks().forEach((track) => track.stop());
    streamVideo = null;
  }

  const video = document.getElementById("videoScan");
  video.srcObject = null;

  document.getElementById("btnDemarrerScan").classList.remove("d-none");
  document.getElementById("btnArreterScan").classList.add("d-none");
  document.getElementById("ligneScan").style.display = "none";
}

// -------------------------------------------------------
// Analyser chaque frame vidéo
// -------------------------------------------------------
function analyserFrame() {
  if (!scanEnCours) return;

  const video = document.getElementById("videoScan");
  const canvas = document.getElementById("canvasScan");

  if (video.readyState === video.HAVE_ENOUGH_DATA) {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    const ctx = canvas.getContext("2d");
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);

    // Utiliser jsQR pour décoder
    if (typeof jsQR !== "undefined") {
      const code = jsQR(imageData.data, imageData.width, imageData.height, {
        inversionAttempts: "dontInvert",
      });

      if (code && code.data) {
        // Ignorer si c'est le même QR code ou si scan bloqué
        if (code.data === dernierQRCode || scanBloque) return;
        traiterQRCode(code.data);
        return; // Pause après détection
      }
    }
  }

  animationFrame = requestAnimationFrame(analyserFrame);
}

// -------------------------------------------------------
// Traiter le QR code détecté
// -------------------------------------------------------
function traiterQRCode(qrData) {
  const idEvenement = document.getElementById("selectionEvenement").value;

  if (!idEvenement) {
    afficherAlerte("Aucun événement sélectionné.", "warning");
    reprendre();
    return;
  }

  // Vibration si disponible
  if (navigator.vibrate) {
    navigator.vibrate(100);
  }

  // Bloquer les rescans du même QR
  dernierQRCode = qrData;
  scanBloque = true;

  // Envoyer au serveur
  fetch(urlBase + "/billet/traiterScan", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      qr_code: qrData,
      id_evenement: parseInt(idEvenement),
    }),
  })
    .then((r) => {
      if (!r.ok) {
        throw new Error("HTTP " + r.status);
      }
      return r.json();
    })
    .then((data) => {
      afficherResultat(data);

      if (data.statut === "valide") {
        nbValides++;
        document.getElementById("nbValides").textContent = nbValides;
      }

      if (data.billets_restants !== undefined) {
        document.getElementById("nbRestants").textContent =
          data.billets_restants;
      }

      // Reprendre le scan après 3 secondes
      setTimeout(reprendre, 3000);
    })
    .catch((err) => {
      console.error("Erreur scan :", err);
      afficherAlerte(
        "Erreur de connexion au serveur. (" + err.message + ")",
        "danger",
      );
      scanBloque = false;
      setTimeout(reprendre, 2000);
    });
}

// -------------------------------------------------------
// Afficher le résultat du scan
// -------------------------------------------------------
function afficherResultat(data) {
  const zone = document.getElementById("resultatScan");
  const icone = document.getElementById("resultatIcone");
  const message = document.getElementById("resultatMessage");
  const detail = document.getElementById("resultatDetail");

  zone.classList.remove("d-none");
  zone.className = "ep-scan-resultat mt-4";

  const configs = {
    valide: {
      classe: "succes",
      couleur: "#16a34a",
      bg: "#dcfce7",
      icone: "✅",
    },
    deja_utilise: {
      classe: "warning",
      couleur: "#d97706",
      bg: "#fef3c7",
      icone: "⚠️",
    },
    invalide: {
      classe: "danger",
      couleur: "#dc2626",
      bg: "#fee2e2",
      icone: "❌",
    },
    erreur: {
      classe: "danger",
      couleur: "#dc2626",
      bg: "#fee2e2",
      icone: "⚠️",
    },
  };

  const cfg = configs[data.statut] || configs.erreur;

  zone.style.background = cfg.bg;
  zone.style.borderLeft = "4px solid " + cfg.couleur;
  icone.textContent = cfg.icone;
  icone.style.fontSize = "3rem";
  message.textContent = data.message;
  message.style.color = cfg.couleur;

  // Afficher le nom de l'invité si disponible
  if (data.nom_invite) {
    detail.innerHTML = '<i class="fa-solid fa-user"></i> ' + data.nom_invite;
    detail.style.color = cfg.couleur;
  } else {
    detail.textContent = "";
  }

  // Billets restants
  const restants = document.getElementById("billetsRestants");
  if (data.billets_restants !== undefined) {
    restants.textContent = data.billets_restants + " billet(s) restant(s)";
    restants.style.display = "inline-block";
  } else {
    restants.style.display = "none";
  }
}

// -------------------------------------------------------
// Reprendre le scan
// -------------------------------------------------------
function reprendre() {
  const zone = document.getElementById("resultatScan");
  zone.classList.add("d-none");
  scanBloque = false;
  dernierQRCode = ""; // Permettre de rescanner un nouveau QR

  if (scanEnCours) {
    animationFrame = requestAnimationFrame(analyserFrame);
  }
}

// -------------------------------------------------------
// Afficher une alerte simple
// -------------------------------------------------------
function afficherAlerte(message, type) {
  const zone = document.getElementById("resultatScan");
  zone.classList.remove("d-none");

  const couleurs = {
    warning: { bg: "#fef3c7", border: "#d97706", texte: "#92400e" },
    danger: { bg: "#fee2e2", border: "#dc2626", texte: "#991b1b" },
    info: { bg: "#e0f2fe", border: "#0284c7", texte: "#0c4a6e" },
  };

  const c = couleurs[type] || couleurs.info;
  zone.style.background = c.bg;
  zone.style.borderLeft = "4px solid " + c.border;

  document.getElementById("resultatIcone").textContent =
    type === "danger" ? "❌" : "ℹ️";
  document.getElementById("resultatMessage").textContent = message;
  document.getElementById("resultatMessage").style.color = c.texte;
  document.getElementById("resultatDetail").textContent = "";
  document.getElementById("billetsRestants").style.display = "none";
}

// ============================================================
// EVENTPASS v2 — JavaScript principal
// Fichier : public/js/principal.js
// ============================================================

document.addEventListener("DOMContentLoaded", function () {
  // --- Compteur de caractères commentaire ---
  const zoneCommentaire = document.getElementById("zoneCommentaire");
  const nbChars = document.getElementById("nbChars");
  if (zoneCommentaire && nbChars) {
    zoneCommentaire.addEventListener("input", function () {
      nbChars.textContent = this.value.length;
      nbChars.style.color =
        this.value.length > 450 ? "#DC2626" : "var(--ep-gris)";
    });
  }

  // --- Fermeture automatique des messages flash ---
  document.querySelectorAll(".ep-flash").forEach(function (msg) {
    setTimeout(function () {
      msg.style.opacity = "0";
      msg.style.transform = "translateY(-10px)";
      msg.style.transition = "all 0.4s ease";
      setTimeout(function () {
        msg.remove();
      }, 400);
    }, 5000);
  });

  // --- Animation au scroll ---
  if ("IntersectionObserver" in window) {
    const observateur = new IntersectionObserver(
      function (entrees) {
        entrees.forEach(function (entree) {
          if (entree.isIntersecting) {
            entree.target.style.opacity = "1";
            entree.target.style.transform = "translateY(0)";
            observateur.unobserve(entree.target);
          }
        });
      },
      { threshold: 0.1 },
    );

    document
      .querySelectorAll(
        ".ep-carte-avantage, .ep-commentaire-item, .ep-carte-evenement, .ep-stat-carte",
      )
      .forEach(function (el) {
        el.style.opacity = "0";
        el.style.transform = "translateY(20px)";
        el.style.transition = "opacity 0.5s ease, transform 0.5s ease";
        observateur.observe(el);
      });
  }

  // --- Navbar lien actif ---
  const lienActuel = window.location.pathname;
  document.querySelectorAll(".ep-nav-lien").forEach(function (lien) {
    const href = lien.getAttribute("href");
    if (href && lienActuel.includes(href) && href !== "/EVPASS/") {
      lien.classList.add("actif");
    }
  });

  // --- Force du mot de passe ---
  const champMdp = document.getElementById("mot_de_passe");
  if (champMdp && document.getElementById("niveauForce")) {
    champMdp.addEventListener("input", function () {
      evaluerForceMdp(this.value);
    });
  }

  // --- Validation email Gmail en temps réel ---
  const champEmail = document.getElementById("email");
  if (champEmail) {
    champEmail.addEventListener("blur", function () {
      const email = this.value.trim();
      if (email && !email.endsWith("@gmail.com")) {
        this.style.borderColor = "#dc2626";
        let hint = this.parentElement.querySelector(".ep-gmail-hint");
        if (!hint) {
          hint = document.createElement("small");
          hint.className = "ep-gmail-hint";
          hint.style.color = "#dc2626";
          hint.style.fontSize = "0.8rem";
          hint.textContent = "⚠️ Seules les adresses @gmail.com sont acceptées";
          this.parentElement.appendChild(hint);
        }
      } else {
        this.style.borderColor = "";
        const hint = this.parentElement.querySelector(".ep-gmail-hint");
        if (hint) hint.remove();
      }
    });
  }

  // --- Drag & drop zone upload ---
  const zoneUpload = document.getElementById("zoneUpload");
  if (zoneUpload) {
    zoneUpload.addEventListener("dragover", function (e) {
      e.preventDefault();
      this.style.borderColor = "var(--ep-bleu-vif)";
      this.style.background = "var(--ep-bleu-pale)";
    });
    zoneUpload.addEventListener("dragleave", function () {
      this.style.borderColor = "";
      this.style.background = "";
    });
    zoneUpload.addEventListener("drop", function (e) {
      e.preventDefault();
      this.style.borderColor = "";
      this.style.background = "";
      const fichier = e.dataTransfer.files[0];
      if (fichier) {
        const input = this.querySelector('input[type="file"]');
        if (input) {
          const dt = new DataTransfer();
          dt.items.add(fichier);
          input.files = dt.files;
          previsualiserImage(input);
        }
      }
    });
  }
});

// --- Toggle affichage mot de passe ---
function toggleMotDePasse(idChamp, bouton) {
  const champ = document.getElementById(idChamp);
  if (!champ) return;
  const estMasque = champ.type === "password";
  champ.type = estMasque ? "text" : "password";
  bouton.innerHTML = estMasque
    ? '<i class="fa-solid fa-eye-slash"></i>'
    : '<i class="fa-solid fa-eye"></i>';
}

// --- Force du mot de passe ---
function evaluerForceMdp(mdp) {
  const niveauEl = document.getElementById("niveauForce");
  const texteEl = document.getElementById("texteForce");
  if (!niveauEl || !texteEl) return;

  let score = 0;
  if (mdp.length >= 6) score++;
  if (mdp.length >= 10) score++;
  if (/[A-Z]/.test(mdp)) score++;
  if (/[0-9]/.test(mdp)) score++;
  if (/[^A-Za-z0-9]/.test(mdp)) score++;

  const niveaux = [
    { pct: "20%", couleur: "#DC2626", texte: "Très faible" },
    { pct: "40%", couleur: "#EA580C", texte: "Faible" },
    { pct: "60%", couleur: "#D97706", texte: "Moyen" },
    { pct: "80%", couleur: "#16A34A", texte: "Fort" },
    { pct: "100%", couleur: "#059669", texte: "Très fort" },
  ];

  const n = niveaux[Math.min(score, 4)];
  niveauEl.style.width = n.pct;
  niveauEl.style.background = n.couleur;
  texteEl.textContent = n.texte;
  texteEl.style.color = n.couleur;
}

// --- Prévisualisation image événement ---
function previsualiserImage(input) {
  const prev = document.getElementById("previsualisation");
  const contenu = document.getElementById("contenuUpload");
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function (e) {
      if (prev) {
        prev.src = e.target.result;
        prev.classList.remove("d-none");
      }
      if (contenu) contenu.style.display = "none";
    };
    reader.readAsDataURL(input.files[0]);
  }
}

// --- Redirection visiteur vers connexion ---
window.redirecterConnexion = function (e) {
  e.preventDefault();
  window.location.href = urlBase + "/auth/connexion";
  return false;
};

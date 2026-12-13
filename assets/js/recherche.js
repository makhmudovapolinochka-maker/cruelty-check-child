// recherche.js — suggestions sous la barre de recherche (pages Recherche)
// Les produits viennent de WordPress (variable ecoRecherche, ajoutée par
// functions.php). Sans JavaScript, le formulaire marche quand même :
// il envoie la recherche à WordPress.

const champ = document.querySelector("#eco-recherche-champ");
const liste = document.querySelector("#eco-recherche-suggestions");
const donnees = window.ecoRecherche || { accueil: "/", produits: [] };
const produits = donnees.produits;

// Comparaison sans majuscules ni accents (« eco » trouve « Éco »)
function normaliser(texte) {
  return texte.normalize("NFD").replace(/[̀-ͯ]/g, "").toLowerCase();
}

// Met en gras la partie tapée (comme dans Figma : « Ma »c Lipliner)
function surligner(texte, saisie) {
  const debut = normaliser(texte).indexOf(normaliser(saisie));
  const span = document.createElement("span");
  if (debut === -1) {
    span.textContent = texte;
    return span;
  }
  const gras = document.createElement("strong");
  gras.textContent = texte.slice(debut, debut + saisie.length);
  span.append(texte.slice(0, debut), gras, texte.slice(debut + saisie.length));
  return span;
}

function fermer() {
  liste.hidden = true;
  liste.replaceChildren();
  champ.setAttribute("aria-expanded", "false");
  champ.removeAttribute("aria-activedescendant");
}

function afficher(saisie) {
  if (saisie.trim().length < 1) {
    fermer();
    return;
  }

  // Marques (une seule fois chacune) puis produits
  const recherche = normaliser(saisie);
  const marques = [...new Set(produits.map((p) => p.marque).filter(Boolean))]
    .filter((m) => normaliser(m).includes(recherche))
    .map((m) => ({
      texte: m,
      type: "Marque",
      lien: `${donnees.accueil}?s=${encodeURIComponent(m)}`,
    }));
  const trouves = produits
    .filter((p) => normaliser(`${p.nom} ${p.marque}`).includes(recherche))
    .map((p) => ({ texte: p.nom, type: "Produit", lien: p.lien }));
  const suggestions = [...marques, ...trouves].slice(0, 6);

  if (suggestions.length === 0) {
    fermer();
    return;
  }

  liste.replaceChildren(
    ...suggestions.map((s, index) => {
      const item = document.createElement("li");
      item.id = `eco-suggestion-${index}`;
      item.className = "eco-recherche__suggestion";
      item.setAttribute("role", "option");
      item.dataset.lien = s.lien;
      const type = document.createElement("span");
      type.className = "eco-recherche__suggestion-type";
      type.textContent = s.type;
      item.append(surligner(s.texte, saisie), type);
      // mousedown : avant que le champ perde le focus
      item.addEventListener("mousedown", (evenement) => {
        evenement.preventDefault();
        window.location.href = s.lien;
      });
      return item;
    })
  );
  liste.hidden = false;
  champ.setAttribute("aria-expanded", "true");
}

// Auto-remplissage : Tab (ou flèche droite en fin de texte) complète
// le champ avec la première suggestion (ou celle choisie aux flèches)
function completer() {
  const choisi = liste.querySelector('[aria-selected="true"]') || liste.firstElementChild;
  if (!choisi || liste.hidden) return false;
  const texte = choisi.firstElementChild.textContent;
  if (normaliser(texte) === normaliser(champ.value)) return false;
  champ.value = texte;
  afficher(texte);
  return true;
}

// Clavier : flèches pour choisir, Entrée pour ouvrir, Échap pour fermer
function deplacer(direction) {
  const items = [...liste.children];
  if (items.length === 0) return;
  const actuel = items.findIndex((item) => item.getAttribute("aria-selected") === "true");
  const suivant = (actuel + direction + items.length) % items.length;
  items.forEach((item, index) => item.setAttribute("aria-selected", String(index === suivant)));
  champ.setAttribute("aria-activedescendant", items[suivant].id);
}

// Texte d'exemple du champ : court sur mobile, long sur desktop (Figma)
const ecranLarge = window.matchMedia("(min-width: 782px)");
function texteExemple() {
  champ.placeholder = ecranLarge.matches
    ? "Rechercher une marque ou un produit…"
    : "Nom du produit";
}

if (champ && liste) {
  // Message en français si on envoie le champ vide (au lieu de l'anglais du navigateur)
  champ.addEventListener("invalid", () => {
    champ.setCustomValidity("Tape le nom d'un produit ou d'une marque.");
  });
  champ.addEventListener("input", () => champ.setCustomValidity(""));

  texteExemple();
  ecranLarge.addEventListener("change", texteExemple);
  champ.addEventListener("input", () => afficher(champ.value));
  champ.addEventListener("blur", fermer);
  champ.addEventListener("keydown", (evenement) => {
    if (evenement.key === "ArrowDown") {
      evenement.preventDefault();
      if (liste.hidden) afficher(champ.value);
      deplacer(1);
    } else if (evenement.key === "ArrowUp") {
      evenement.preventDefault();
      deplacer(-1);
    } else if (evenement.key === "Tab" && !evenement.shiftKey) {
      if (completer()) evenement.preventDefault();
    } else if (evenement.key === "ArrowRight" && champ.selectionStart === champ.value.length) {
      completer();
    } else if (evenement.key === "Escape") {
      fermer();
    } else if (evenement.key === "Enter") {
      const choisi = liste.querySelector('[aria-selected="true"]');
      if (choisi) {
        evenement.preventDefault();
        window.location.href = choisi.dataset.lien;
      }
    }
  });
}

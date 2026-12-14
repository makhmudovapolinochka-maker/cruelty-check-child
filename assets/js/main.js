// main.js — comportements communs du thème Cruelty Check
// Chargé avec defer par functions.php : le HTML est déjà lu.

// 1. Signale que JavaScript est actif (<html class="js">).
//    Sans JS, .js .reveal ne cible rien : tout reste visible.
document.documentElement.classList.add("js");

// 2. Apparition au défilement (cours 08)
//    Dans Gutenberg : classe « reveal » sur les blocs à faire apparaître.
//    .eco-actions : la section entière déclenche ses cartes ensemble.
const elementsReveal = document.querySelectorAll(".reveal, .eco-actions");

if (elementsReveal.length > 0) {
  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver((entrees) => {
      entrees.forEach((entree) => {
        if (entree.isIntersecting) {
          entree.target.classList.add("is-visible");
          observer.unobserve(entree.target); // une seule fois
        }
      });
    }, { threshold: 0.2 });

    elementsReveal.forEach((element) => observer.observe(element));
  } else {
    // Plan B : navigateur trop ancien, on affiche tout
    elementsReveal.forEach((element) => element.classList.add("is-visible"));
  }
}

// 3. Menu : souligner la page en cours
//    Les liens du menu sont « /?pagename=… » : WordPress met
//    aria-current="page" sur TOUS les liens (même chemin « / »).
//    On compare le « pagename » de l'adresse avec celui de chaque lien.
//    Fiche produit et résultats de recherche → « Recherche ».
const corps = document.body.classList;
const pageEnCours =
  new URLSearchParams(window.location.search).get("pagename") ||
  (corps.contains("single-produit") || corps.contains("search") ? "recherche" : "");

document.querySelectorAll(".eco-nav a.wp-block-navigation-item__content").forEach((lien) => {
  const cible = new URL(lien.href, window.location.href).searchParams.get("pagename");
  const actif = cible !== null && cible === pageEnCours;

  lien.classList.toggle("est-actif", actif);

  if (actif) {
    lien.setAttribute("aria-current", "page");
  } else {
    lien.removeAttribute("aria-current");
  }
});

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

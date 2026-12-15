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

// 4. FAQ du Guide : ouverture et fermeture douces des questions
//    Les blocs « Détails » s'ouvrent d'un coup par défaut.
//    On anime la hauteur de la case (Web Animations API).
//    Mouvement réduit demandé ou navigateur ancien : ouverture normale.
const questionsFaq = document.querySelectorAll(".eco-guide-faq details");
const mouvementReduit = window.matchMedia("(prefers-reduced-motion: reduce)");

function animerQuestion(details, ouvrir) {
  const hauteurDepart = details.getBoundingClientRect().height;

  // Une animation déjà en cours (double clic) repart d'où elle en est
  if (details.animationFaq) {
    details.animationFaq.cancel();
  }

  // Mesure des deux hauteurs (fermée / ouverte) avant d'animer
  details.open = false;
  const hauteurFermee = details.getBoundingClientRect().height;
  details.open = true;
  const hauteurOuverte = details.getBoundingClientRect().height;

  details.dataset.etat = ouvrir ? "ouverture" : "fermeture";
  details.style.overflow = "hidden";
  details.style.boxSizing = "border-box";

  const animation = details.animate(
    { height: [hauteurDepart + "px", (ouvrir ? hauteurOuverte : hauteurFermee) + "px"] },
    { duration: 450, easing: "cubic-bezier(0.22, 1, 0.36, 1)" } // départ rapide, arrivée douce
  );
  details.animationFaq = animation;

  // La réponse apparaît en fondu pendant l'ouverture
  if (ouvrir) {
    details.querySelectorAll(":scope > :not(summary)").forEach((reponse) => {
      reponse.animate({ opacity: [0, 1] }, { duration: 450, easing: "ease-out" });
    });
  }

  const nettoyer = () => {
    details.style.overflow = "";
    details.style.boxSizing = "";
    details.animationFaq = null;
  };

  animation.onfinish = () => {
    details.open = ouvrir;
    delete details.dataset.etat;
    nettoyer();
  };
  animation.oncancel = nettoyer;
}

questionsFaq.forEach((details) => {
  const question = details.querySelector("summary");

  if (!question || typeof details.animate !== "function") {
    return;
  }

  // Le clic (et Entrée / Espace au clavier) passe par le summary
  question.addEventListener("click", (evenement) => {
    if (mouvementReduit.matches) {
      return; // ouverture immédiate, comme avant
    }

    evenement.preventDefault();

    // Pendant une animation, un nouveau clic inverse le sens
    const ouvrir = details.dataset.etat
      ? details.dataset.etat === "fermeture"
      : !details.open;

    animerQuestion(details, ouvrir);
  });
});

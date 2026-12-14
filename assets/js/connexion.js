// connexion.js — onglets « Créer un compte / Se connecter » (page connexion)
// Sans JS, les onglets sont des liens (?onglet=…) et la page se recharge.
// Avec JS, ils deviennent de vrais onglets accessibles (rôles ARIA,
// flèches gauche / droite, Début / Fin), sans recharger la page.

const compte = document.querySelector(".eco-compte[data-onglet]");

if (compte) {
  const liste = compte.querySelector(".eco-compte__onglets");
  const onglets = Array.from(compte.querySelectorAll(".eco-compte__onglet"));
  const panneaux = onglets.map((onglet) =>
    document.getElementById(onglet.dataset.panneau)
  );

  // Rôles ARIA : liste d'onglets, onglets, panneaux
  liste.setAttribute("role", "tablist");
  liste.setAttribute("aria-label", "Mon compte");

  onglets.forEach((onglet, index) => {
    onglet.setAttribute("role", "tab");
    onglet.setAttribute("aria-controls", onglet.dataset.panneau);
    onglet.removeAttribute("aria-current");
    panneaux[index].setAttribute("role", "tabpanel");
    panneaux[index].setAttribute("aria-labelledby", onglet.id);
  });

  function activer(index, avecFocus) {
    onglets.forEach((onglet, i) => {
      const actif = i === index;
      onglet.setAttribute("aria-selected", actif ? "true" : "false");
      onglet.tabIndex = actif ? 0 : -1;
      panneaux[i].hidden = !actif;
    });

    compte.dataset.onglet = index === 0 ? "inscription" : "connexion";

    if (avecFocus) {
      onglets[index].focus();
    }
  }

  // Onglet de départ : celui choisi par le serveur
  activer(compte.dataset.onglet === "connexion" ? 1 : 0, false);

  onglets.forEach((onglet, index) => {
    onglet.addEventListener("click", (evenement) => {
      evenement.preventDefault();
      activer(index, false);
    });

    onglet.addEventListener("keydown", (evenement) => {
      const dernier = onglets.length - 1;
      let cible = null;

      if (evenement.key === "ArrowRight") cible = index === dernier ? 0 : index + 1;
      if (evenement.key === "ArrowLeft") cible = index === 0 ? dernier : index - 1;
      if (evenement.key === "Home") cible = 0;
      if (evenement.key === "End") cible = dernier;

      if (cible !== null) {
        evenement.preventDefault();
        activer(cible, true);
      }
    });
  });
}

// chatbot.js — ouvre et ferme le panneau « Ton assistant »
// Le chatbot lui-même (questions, réponses, IA) vient de l'extension Eco IA.

const ecoChat = document.querySelector("[data-eco-chat]");

if (ecoChat) {
  const bulle = ecoChat.querySelector(".eco-chat__bulle");
  const panneau = ecoChat.querySelector(".eco-chat__panneau");
  const boutonFermer = ecoChat.querySelector(".eco-chat__fermer");

  function ouvrir() {
    panneau.hidden = false;
    bulle.hidden = true;
    bulle.setAttribute("aria-expanded", "true");

    // Focus dans le champ de question s'il est visible, sinon sur la croix
    const champ = panneau.querySelector("textarea");
    if (champ && !champ.closest("[hidden]")) {
      champ.focus();
    } else {
      boutonFermer.focus();
    }
  }

  function fermer() {
    panneau.hidden = true;
    bulle.hidden = false;
    bulle.setAttribute("aria-expanded", "false");
    bulle.focus();
  }

  bulle.addEventListener("click", ouvrir);
  boutonFermer.addEventListener("click", fermer);

  // Échap ferme le panneau (clavier)
  panneau.addEventListener("keydown", (evenement) => {
    if (evenement.key === "Escape") {
      fermer();
    }
  });
}

// quiz.js — Éco-quiz : questions, progression, score et correction
// Chargé avec defer, seulement sur la page « eco-quiz » (functions.php).
// La page est construite à la main dans l'éditeur ; ce script remplit :
//   .eco-quiz-zone        → la carte question (Group vide au départ)
//   .eco-quiz-resultat    → score, message et correction (caché au départ)
// Les questions sont dans quiz-donnees.js (window.ecoQuizDonnees).

(function () {
  const donnees = window.ecoQuizDonnees;
  const zone = document.querySelector(".eco-quiz-zone");
  const resultat = document.querySelector(".eco-quiz-resultat");

  if (!donnees || !zone) {
    return;
  }

  // Animation de défilement seulement si la personne l'accepte
  const mouvementReduit = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // État du quiz
  let niveau = null; // objet niveau en cours
  let position = 0; // numéro de la question (0 à 9)
  let choix = []; // réponse choisie pour chaque question

  // ---------- Outils ----------

  // Crée un élément avec une classe et, si besoin, un texte
  function creer(balise, classe, texte) {
    const element = document.createElement(balise);
    if (classe) {
      element.className = classe;
    }
    if (texte !== undefined) {
      element.textContent = texte;
    }
    return element;
  }

  function defiler(element) {
    element.scrollIntoView({ behavior: mouvementReduit ? "auto" : "smooth", block: "start" });
  }

  function trouverNiveau(id) {
    return donnees.niveaux.find((n) => n.id === id);
  }

  // ---------- Démarrer un niveau ----------

  function demarrer(id) {
    const trouve = trouverNiveau(id);
    if (!trouve) {
      return;
    }
    niveau = trouve;
    position = 0;
    choix = [];

    if (resultat) {
      resultat.classList.remove("est-visible");
    }

    afficherQuestion();
    defiler(zone);
  }

  // ---------- Carte question ----------

  function afficherQuestion() {
    const total = niveau.questions.length;
    const question = niveau.questions[position];
    const pourcent = Math.round(((position + 1) / total) * 100);

    const carte = creer("article", "eco-quiz-carte");

    // En-tête : compteur, barre de progression, niveau
    const entete = creer("header", "eco-quiz-carte__entete");
    entete.append(creer("p", "eco-quiz-compteur", "Question " + (position + 1) + "/" + total));

    const progression = creer("div", "eco-quiz-progression");
    const barre = creer("div", "eco-quiz-barre");
    barre.setAttribute("role", "progressbar");
    barre.setAttribute("aria-label", "Progression du quiz");
    barre.setAttribute("aria-valuemin", "0");
    barre.setAttribute("aria-valuemax", String(total));
    barre.setAttribute("aria-valuenow", String(position + 1));
    const remplissage = creer("span", "eco-quiz-barre__remplissage");
    remplissage.style.width = pourcent + "%";
    barre.append(remplissage);
    progression.append(barre, creer("span", "eco-quiz-pourcent", pourcent + " %"));
    entete.append(progression);

    entete.append(creer("p", "eco-quiz-niveau-actif", "Niveau " + niveau.nom));
    carte.append(entete);

    // Question et réponses : un vrai groupe de boutons radio (clavier, lecteur d'écran)
    const corps = creer("fieldset", "eco-quiz-corps");
    const legende = creer("legend", "eco-quiz-question", question.question);
    legende.tabIndex = -1; // reçoit le focus à chaque nouvelle question
    corps.append(legende);

    const liste = creer("div", "eco-quiz-reponses");
    question.reponses.forEach((texte, index) => {
      const etiquette = creer("label", "eco-quiz-reponse");
      const radio = creer("input");
      radio.type = "radio";
      radio.name = "eco-quiz-reponse";
      radio.value = String(index);
      radio.checked = choix[position] === index;
      radio.addEventListener("change", () => {
        choix[position] = index;
        boutonSuivant.disabled = false;
      });
      etiquette.append(radio, creer("span", "eco-quiz-pastille"), creer("span", "eco-quiz-reponse__texte", texte));
      etiquette.querySelector(".eco-quiz-pastille").setAttribute("aria-hidden", "true");
      liste.append(etiquette);
    });
    corps.append(liste);
    carte.append(corps);

    // Navigation : précédente (pas sur la 1re question) / suivante ou résultat
    const navigation = creer("div", "eco-quiz-nav");

    if (position > 0) {
      const boutonPrecedent = creer("button", "eco-quiz-precedente", "Question précédente");
      boutonPrecedent.type = "button";
      boutonPrecedent.addEventListener("click", () => {
        position -= 1;
        afficherQuestion();
      });
      navigation.append(boutonPrecedent);
    }

    const derniere = position === total - 1;
    const boutonSuivant = creer("button", "eco-quiz-suivante", derniere ? "Voir mon résultat" : "Question suivante");
    boutonSuivant.type = "button";
    boutonSuivant.disabled = choix[position] === undefined; // il faut d'abord répondre
    boutonSuivant.addEventListener("click", () => {
      if (derniere) {
        afficherResultat();
      } else {
        position += 1;
        afficherQuestion();
      }
    });
    navigation.append(boutonSuivant);
    carte.append(navigation);

    zone.replaceChildren(carte);
    legende.focus({ preventScroll: true });
  }

  // ---------- Résultat ----------

  function afficherResultat() {
    const total = niveau.questions.length;
    const score = niveau.questions.reduce(
      (somme, question, index) => somme + (choix[index] === question.bonne ? 1 : 0),
      0
    );

    // Écran de fin dans la zone du quiz
    const fin = creer("div", "eco-quiz-fin");
    fin.append(creer("p", "", "Quiz terminé ! Ton résultat est juste en dessous."));
    zone.replaceChildren(fin);

    if (!resultat) {
      return;
    }

    const titre = resultat.querySelector(".eco-quiz-titre-resultat");
    if (titre) {
      titre.textContent = "Ton résultat · Niveau " + niveau.nom;
    }

    const valeur = resultat.querySelector(".eco-quiz-score");
    if (valeur) {
      valeur.textContent = score + "/" + total;
    }

    const message = resultat.querySelector(".eco-quiz-message");
    if (message) {
      const trouve = donnees.messages.find((m) => score >= m.min);
      message.textContent = trouve ? trouve.texte : "";
    }

    // « Niveau suivant » caché après le niveau Expert
    const index = donnees.niveaux.indexOf(niveau);
    const boutonNiveau = resultat.querySelector(".eco-quiz-btn-suivant");
    if (boutonNiveau) {
      boutonNiveau.hidden = index === donnees.niveaux.length - 1;
    }

    construireCorrection();

    resultat.classList.add("est-visible");
    defiler(resultat);
  }

  // Liste « Ta correction » : un bloc qui s'ouvre par question
  function construireCorrection() {
    const conteneur = resultat.querySelector(".eco-quiz-correction");
    if (!conteneur) {
      return;
    }

    const icones = window.ecoQuizIcones || ""; // dossier des icônes (functions.php)
    let premiereErreurOuverte = false;
    const blocs = niveau.questions.map((question, index) => {
      const juste = choix[index] === question.bonne;
      const bloc = creer("details", "eco-quiz-correction__item " + (juste ? "est-juste" : "est-faux"));

      // La première erreur est ouverte (Figma)
      if (!juste && !premiereErreurOuverte) {
        bloc.open = true;
        premiereErreurOuverte = true;
      }

      const resume = creer("summary", "eco-quiz-correction__resume");
      const icone = creer("img", "eco-quiz-correction__icone");
      icone.src = icones + (juste ? "critere-oui.svg" : "critere-non.svg");
      icone.alt = juste ? "Juste" : "Faux";
      icone.width = 48;
      icone.height = 48;
      resume.append(icone, creer("span", "", "Question " + (index + 1) + " – " + question.question));
      bloc.append(resume);

      const detail = creer("div", "eco-quiz-correction__detail");
      const taReponse = creer("p");
      taReponse.append(creer("strong", "", "Ta réponse : "), question.reponses[choix[index]] || "—");
      const bonne = creer("p");
      bonne.append(creer("strong", "", "La bonne réponse : "), question.reponses[question.bonne]);
      detail.append(taReponse, bonne, creer("p", "eco-quiz-correction__explication", question.explication));
      bloc.append(detail);

      return bloc;
    });

    conteneur.replaceChildren(...blocs);
  }

  // ---------- Boutons de la page ----------

  // Cartes niveau : le bouton « Commencer » de chaque carte
  // (classe de la carte : eco-quiz-niveau--debutant / --intermediaire / --expert)
  document.querySelectorAll(".eco-quiz-niveau").forEach((carte) => {
    const lien = carte.querySelector("a");
    const trouve = donnees.niveaux.find((n) => carte.classList.contains("eco-quiz-niveau--" + n.id));
    if (!lien || !trouve) {
      return;
    }
    lien.addEventListener("click", (evenement) => {
      evenement.preventDefault();
      demarrer(trouve.id);
    });
  });

  if (resultat) {
    // « Recommencer » : même niveau, depuis la question 1
    const recommencer = resultat.querySelector(".eco-quiz-btn-recommencer a");
    if (recommencer) {
      recommencer.addEventListener("click", (evenement) => {
        evenement.preventDefault();
        if (niveau) {
          demarrer(niveau.id);
        }
      });
    }

    // « Niveau suivant »
    const suivant = resultat.querySelector(".eco-quiz-btn-suivant a");
    if (suivant) {
      suivant.addEventListener("click", (evenement) => {
        evenement.preventDefault();
        const index = donnees.niveaux.indexOf(niveau);
        const prochain = donnees.niveaux[index + 1];
        if (prochain) {
          demarrer(prochain.id);
        }
      });
    }
  }
})();

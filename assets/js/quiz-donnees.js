// quiz-donnees.js — les 30 questions de l'Éco-quiz (3 niveaux × 10)
// Pour modifier une question : changer le texte entre guillemets.
// « bonne » = numéro de la bonne réponse : 0 = la 1re, 1 = la 2e, 2 = la 3e.
// Textes vérifiés le 14/12/2026.

window.ecoQuizDonnees = {
  "niveaux": [
    {
      "id": "debutant",
      "nom": "Débutant",
      "questions": [
        {
          "question": "Pourquoi les tests sur les animaux sont-ils encore pratiqués dans certains pays ?",
          "reponses": [
            "Parce qu'ils sont nécessaires pour garantir la sécurité des produits cosmétiques.",
            "Parce que certaines lois locales l'imposent encore, notamment pour des raisons réglementaires.",
            "Parce qu'ils sont plus rapides et moins coûteux que d'autres méthodes."
          ],
          "bonne": 1,
          "explication": "Certains pays exigent encore des tests pour autoriser la vente de certains produits. Des méthodes sans animaux existent et sont fiables."
        },
        {
          "question": "Lequel de ces ingrédients est d'origine animale ?",
          "reponses": [
            "L'aloe vera",
            "Le carmin",
            "L'huile de jojoba"
          ],
          "bonne": 1,
          "explication": "Le carmin (E120) est un colorant rouge obtenu à partir de cochenilles, de petits insectes."
        },
        {
          "question": "En Belgique, où jette-t-on un tube de crème vide ?",
          "reponses": [
            "Dans le sac des déchets résiduels",
            "Dans le sac bleu PMC, bien vidé",
            "Dans la bulle à verre"
          ],
          "bonne": 1,
          "explication": "Le sac bleu PMC accepte les emballages en plastique, dont les tubes, à condition qu'ils soient bien vidés."
        },
        {
          "question": "Que signifie « cruelty-free » ?",
          "reponses": [
            "Le produit ne contient aucun ingrédient animal.",
            "Le produit et ses ingrédients n'ont pas été testés sur les animaux.",
            "Le produit est fabriqué en Europe."
          ],
          "bonne": 1,
          "explication": "Cruelty-free parle des tests. Les ingrédients, c'est la mention « vegan »."
        },
        {
          "question": "Que signifie « vegan » pour un cosmétique ?",
          "reponses": [
            "Il ne contient aucun ingrédient d'origine animale.",
            "Il est forcément bio.",
            "Il n'a jamais été testé sur les animaux."
          ],
          "bonne": 0,
          "explication": "Vegan parle des ingrédients. Un produit vegan n'est pas forcément bio ni forcément cruelty-free."
        },
        {
          "question": "Depuis quand l'Union européenne interdit-elle la vente de cosmétiques testés sur les animaux ?",
          "reponses": [
            "2004",
            "2013",
            "2020"
          ],
          "bonne": 1,
          "explication": "Depuis le 11 mars 2013, la vente dans l'UE de cosmétiques testés sur les animaux est interdite."
        },
        {
          "question": "Quel label montre un lapin qui saute, entouré d'étoiles ?",
          "reponses": [
            "Leaping Bunny",
            "The Vegan Society",
            "EVE Vegan"
          ],
          "bonne": 0,
          "explication": "C'est le logo de Leaping Bunny, le label de Cruelty Free International."
        },
        {
          "question": "La cire d'abeille est-elle vegan ?",
          "reponses": [
            "Oui, car elle est naturelle.",
            "Non, car elle est produite par les abeilles.",
            "Oui, si elle est bio."
          ],
          "bonne": 1,
          "explication": "Tout ce qui vient d'un animal, même naturel, n'est pas vegan : cire d'abeille, miel, lanoline…"
        },
        {
          "question": "Qu'est-ce qu'un emballage rechargeable ?",
          "reponses": [
            "Un emballage que l'on jette après chaque usage.",
            "On garde le flacon et on achète une recharge.",
            "Un emballage forcément en carton."
          ],
          "bonne": 1,
          "explication": "On réutilise le contenant et on rachète seulement le produit, en éco-recharge ou en vrac."
        },
        {
          "question": "La mention « non testé sur les animaux » suffit-elle pour être sûr ?",
          "reponses": [
            "Oui, elle est contrôlée par la loi.",
            "Non, seul un label contrôlé donne une vraie garantie.",
            "Oui, si le produit est vendu en Europe."
          ],
          "bonne": 1,
          "explication": "Cette mention n'est vérifiée par personne. Fie-toi plutôt à un label comme Leaping Bunny."
        }
      ]
    },
    {
      "id": "intermediaire",
      "nom": "Intermédiaire",
      "questions": [
        {
          "question": "Quelle loi européenne peut encore imposer des tests sur certains ingrédients ?",
          "reponses": [
            "Le règlement REACH",
            "Le RGPD",
            "Le règlement sur les emballages"
          ],
          "bonne": 0,
          "explication": "REACH encadre les substances chimiques. Pour certaines d'entre elles, des tests peuvent encore être exigés."
        },
        {
          "question": "D'où vient la lanoline ?",
          "reponses": [
            "Du pétrole",
            "De la laine de mouton",
            "D'une plante"
          ],
          "bonne": 1,
          "explication": "La lanoline est une graisse extraite de la laine des moutons. Elle n'est donc pas vegan."
        },
        {
          "question": "Dans les cosmétiques classiques, d'où vient le plus souvent le collagène ?",
          "reponses": [
            "D'animaux (peaux, arêtes de poisson)",
            "D'algues",
            "De minéraux"
          ],
          "bonne": 0,
          "explication": "Il est généralement extrait de tissus animaux. Des alternatives végétales existent : cherche la mention vegan."
        },
        {
          "question": "Quelle est la différence entre Leaping Bunny et PETA ?",
          "reponses": [
            "Leaping Bunny fait des audits indépendants, PETA repose sur un engagement écrit.",
            "PETA fait des audits chaque année, Leaping Bunny non.",
            "Il n'y a aucune différence."
          ],
          "bonne": 0,
          "explication": "Leaping Bunny contrôle toute la chaîne de fournisseurs avec des audits. PETA demande un engagement écrit signé par la marque."
        },
        {
          "question": "Un produit vegan peut-il avoir été testé sur les animaux ?",
          "reponses": [
            "Non, jamais.",
            "Oui, car vegan parle des ingrédients, pas des tests.",
            "Seulement s'il est vendu hors d'Europe."
          ],
          "bonne": 1,
          "explication": "Pour être sûr des deux, cherche un produit à la fois vegan et cruelty-free."
        },
        {
          "question": "Quel label vegan européen, créé en 2016, fait des audits physiques en usine ?",
          "reponses": [
            "EVE Vegan",
            "Leaping Bunny",
            "PETA Beauty Without Bunnies"
          ],
          "bonne": 0,
          "explication": "EVE Vegan est un label européen qui contrôle les sites de production sur place."
        },
        {
          "question": "Une marque cruelty-free peut-elle appartenir à un groupe qui teste sur les animaux ?",
          "reponses": [
            "Non, c'est interdit.",
            "Oui, le label certifie la marque, pas son groupe.",
            "Seulement si la marque est vegan."
          ],
          "bonne": 1,
          "explication": "La maison mère peut vendre ailleurs des produits testés. À toi de décider si cela te convient."
        },
        {
          "question": "Où va un pot de crème en verre, en Belgique ?",
          "reponses": [
            "Dans le sac bleu PMC",
            "Dans la bulle à verre",
            "Dans les papiers-cartons"
          ],
          "bonne": 1,
          "explication": "Le verre ne va pas dans le sac PMC. Il se dépose dans la bulle à verre."
        },
        {
          "question": "D'où provenait traditionnellement le squalane ?",
          "reponses": [
            "Du foie de requin",
            "Du lait de vache",
            "Du miel"
          ],
          "bonne": 0,
          "explication": "Il a longtemps été extrait du foie de requin. Il existe aujourd'hui en version végétale (olive, canne à sucre)."
        },
        {
          "question": "Avant de jeter un tube dans le sac PMC, que faut-il faire ?",
          "reponses": [
            "Le rincer obligatoirement à l'eau chaude.",
            "Le vider complètement.",
            "Le couper en morceaux."
          ],
          "bonne": 1,
          "explication": "Un emballage bien vidé suffit. Il n'est pas nécessaire de le rincer."
        }
      ]
    },
    {
      "id": "expert",
      "nom": "Expert",
      "questions": [
        {
          "question": "Quel règlement encadre les produits cosmétiques dans l'Union européenne ?",
          "reponses": [
            "Le règlement (CE) n° 1223/2009",
            "Le règlement REACH",
            "Le RGPD"
          ],
          "bonne": 0,
          "explication": "Le règlement 1223/2009 fixe les règles des cosmétiques, dont l'interdiction des tests sur les animaux."
        },
        {
          "question": "Depuis quand les tests sur les produits cosmétiques finis sont-ils interdits dans l'UE ?",
          "reponses": [
            "2004",
            "2009",
            "2013"
          ],
          "bonne": 0,
          "explication": "Les tests sur produits finis sont interdits depuis 2004, ceux sur les ingrédients depuis 2009, et la vente de produits testés depuis 2013."
        },
        {
          "question": "Combien de citoyens européens ont signé en 2023 pour mettre fin aux tests sur les animaux ?",
          "reponses": [
            "Environ 120 000",
            "Environ 1,2 million",
            "Environ 12 millions"
          ],
          "bonne": 1,
          "explication": "L'initiative citoyenne européenne « Save Cruelty Free Cosmetics » a réuni plus d'un million de signatures."
        },
        {
          "question": "Sur quoi repose le label PETA « Beauty Without Bunnies » ?",
          "reponses": [
            "Des audits indépendants chaque année",
            "Un engagement écrit signé par la marque",
            "Des tests en laboratoire"
          ],
          "bonne": 1,
          "explication": "La marque s'engage par écrit à ne pas tester, ni elle ni ses fournisseurs. Il n'y a pas d'audit."
        },
        {
          "question": "Que certifie The Vegan Society ?",
          "reponses": [
            "Des produits",
            "Des marques entières",
            "Des usines"
          ],
          "bonne": 0,
          "explication": "The Vegan Society certifie produit par produit. Une marque peut donc avoir des produits certifiés et d'autres non."
        },
        {
          "question": "Depuis quand le nouveau règlement européen sur les emballages s'applique-t-il ?",
          "reponses": [
            "Le 1er janvier 2025",
            "Le 12 août 2026",
            "En 2030"
          ],
          "bonne": 1,
          "explication": "Il s'applique dans toute l'UE depuis le 12 août 2026 et vise des emballages plus recyclables et réutilisables."
        },
        {
          "question": "Pourquoi REACH peut-il imposer des tests sur un ingrédient utilisé en cosmétique ?",
          "reponses": [
            "Parce que les marques le demandent.",
            "Parce que la substance est aussi évaluée pour la sécurité des travailleurs et de l'environnement.",
            "Parce que REACH concerne seulement les cosmétiques."
          ],
          "bonne": 1,
          "explication": "REACH s'applique à toutes les substances chimiques, pas seulement aux cosmétiques."
        },
        {
          "question": "Quel ingrédient peut être d'origine animale ou végétale, sans que l'étiquette le précise ?",
          "reponses": [
            "L'eau",
            "La glycérine",
            "L'aloe vera"
          ],
          "bonne": 1,
          "explication": "La glycérine peut venir de graisses animales ou d'huiles végétales. Seul un label vegan garantit l'origine."
        },
        {
          "question": "Lequel de ces emballages est refusé dans le sac PMC ?",
          "reponses": [
            "Un tube de dentifrice vide",
            "Une bouteille de shampoing vide",
            "Un flacon avec un pictogramme de danger"
          ],
          "bonne": 2,
          "explication": "Sont refusés les emballages avec pictogramme de danger, bouchon de sécurité enfant ou de plus de 8 litres."
        },
        {
          "question": "Quel label contrôle toute la chaîne de fournisseurs avec des audits indépendants ?",
          "reponses": [
            "Leaping Bunny",
            "PETA Beauty Without Bunnies",
            "Aucun label ne le fait"
          ],
          "bonne": 0,
          "explication": "Leaping Bunny vérifie chaque année les fournisseurs de la marque, avec des audits indépendants."
        }
      ]
    }
  ]
};

// Message affiché selon le score (sur 10)
window.ecoQuizDonnees.messages = [
  { min: 10, texte: "Sans faute ! Tu peux passer au niveau suivant." },
  { min: 7, texte: "Bien joué ! Tu sais déjà repérer l'essentiel." },
  { min: 4, texte: "Pas mal ! Encore un petit effort pour devenir incollable." },
  { min: 0, texte: "Pas de panique ! Relis le guide des mentions et retente ta chance." }
];

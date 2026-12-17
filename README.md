# Cruelty Check – Thème enfant WordPress

Thème enfant basé sur **Twenty Twenty-Five** pour le projet **Cruelty Check** (Projet 2 – EMU2).

## Le concept

Cruelty Check est un site web qui aide les jeunes consommateurs de maquillage à adopter une routine beauté plus écoresponsable.
Grâce à un moteur de recherche par marque ou par produit, l'utilisateur vérifie en quelques secondes trois critères clés :

- le statut **cruelty-free** (pas de tests sur les animaux)
- la certification **végan**
- l'**impact écoresponsable** (emballage, recharges)

**Public cible :** les 18-25 ans, sensibles à l'éthique mais débutants sur le sujet, qui cherchent l'information sur leur téléphone au moment de l'achat.

**Notre message :** « Avant d'acheter, vérifie ta marque en quelques secondes. »

## Réalisation

Projet réalisé par **Polina Makhmudova** : conception, maquettes, contenus, développement, tests et mise en ligne.

## Fonctionnalités en ligne

Site en ligne : https://crueltycheck.emu.isfsc.be

- Menu principal (burger sur mobile) et sélecteur de langue FR / EN visible dans l'en-tête (Polylang ; page d'accueil traduite en anglais)
- Recherche d'une marque ou d'un produit, avec suggestions
- Recherches populaires
- Fiche produit : cruelty-free, vegan, emballage, recharge, labels et source
- Guide des mentions (Cruelty-Free, Vegan, Emballage responsable), avec FAQ en accordéon animée et sources vérifiées
- Éco-quiz : 3 niveaux de 10 questions, barre de progression, score et correction
- Compte facultatif (inscription et connexion sans extension)
- Chatbot IA « Ton assistant » sur toutes les pages

## Fonction intelligente : le chatbot IA

**Pourquoi ?** Nos visiteurs confondent souvent les mentions végan, cruelty-free et
emballage responsable, et doivent chercher l'information sur plusieurs pages.
Le chatbot leur donne une explication simple en quelques secondes.

**Comment ça marche ?**
- **Où :** une bulle « J'attends ta question 🐰 » en bas à droite de toutes les pages ; elle ouvre le panneau « Ton assistant » (plein écran sur mobile)
- **Entrée :** le visiteur pose sa question
- **Traitement :** l'extension **Eco IA** de l'école (route `/eco/v1/ia`) cherche la réponse uniquement dans les contenus du site
- **Sortie :** une réponse courte, la mention « IA » et un lien vers la page source

**États affichés :** attente de la réponse, réponse reçue, aucune réponse trouvée, erreur.

**Cas limites prévus :** question hors sujet, allergie, santé, grossesse.

**Limites :** il ne cherche pas sur Internet et ne répond qu'à partir des informations du site.

**Solution de repli (plan B) :** si le chatbot ne peut pas répondre (service indisponible,
question hors sujet), un bouton renvoie vers la FAQ du Guide des mentions.

**Sécurité et transparence**
- Aucune clé d'API dans le code ni dans GitHub : la clé est saisie dans WordPress (Réglages › Connecteurs)
- Si le visiteur écrit un e-mail, un téléphone ou un nom, le chatbot lui demande de le retirer
- Le visiteur voit clairement qu'il parle à une IA ; une page « Données personnelles » explique le traitement

## Optimisation (audit du 17 décembre 2026)

Lighthouse, mobile, navigation privée :

| Page | Performance | Accessibilité | Bonnes pratiques | SEO | LCP | CLS |
|---|---|---|---|---|---|---|
| Accueil (avant) | 92 | 100 | 100 | 92 | 2,0 s | 0,17 |
| Accueil (après) | 99 | 100 | 100 | 100 | 2,0 s | 0 |
| Recherche (après) | 99 | 100 | 100 | 100 | 2,0 s | 0 |

WAVE : 0 erreur et 0 erreur de contraste sur l'Accueil et la Recherche.

Corrections faites :
- **CLS 0,17 → 0** : préchargement des 2 polices (`inc/polices.php`)
- **SEO 92 → 100** : meta description depuis le champ « Extrait » de chaque page (`inc/seo.php`)
- Polices en woff2 hébergées dans le thème, images en WebP, scripts en `defer`, animations coupées avec `prefers-reduced-motion`

## Outils utilisés

- **WordPress** et le thème parent **Twenty Twenty-Five** : CMS du site
- **Champs personnalisés** du thème (sans extension) : fiches produits
- **Polylang** : version française et anglaise
- **Eco IA** (extension de l'école) : chatbot
- **Wordfence** : sécurité
- **Local** : environnement WordPress en local
- **Git, GitHub et GitHub Desktop** : versionnement
- **FileZilla** : mise en ligne sur le serveur de l'école
- **Visual Studio Code** : éditeur de code
- **Lighthouse et WAVE** : audit

## Structure du thème

```
cruelty-check-child/
├── assets/
│   ├── css/        → styles par page (accueil, guide, quiz, recherche, connexion, chatbot)
│   ├── fonts/      → polices woff2 (Source Serif 4, Pinyon Script)
│   ├── images/     → images WebP et icônes SVG
│   └── js/         → scripts (quiz, recherche, connexion, chatbot, FAQ)
├── inc/            → fonctions PHP par sujet
│   ├── produits.php  → type de contenu « Produit », fiche et recherche
│   ├── compte.php    → inscription et connexion
│   ├── langues.php   → sélecteur FR / EN
│   ├── chatbot.php   → bulle et panneau du chatbot
│   ├── seo.php       → meta description
│   └── polices.php   → préchargement des polices
├── parts/          → en-tête et pied de page
├── patterns/       → compositions de blocs
├── templates/      → modèles de pages
├── functions.php   → chargement des fichiers et des styles
├── theme.json      → couleurs, typographies, espacements (tokens)
├── README.md       → présentation du projet
└── style.css       → identité du thème et styles communs
```

## Nos conventions

### Branches
- `main` : version stable, on ne travaille **jamais** directement dessus
- `feature/nom` : nouvelle fonctionnalité (ex. `feature/fiche-marque`)
- `fix/nom` : correction (ex. `fix/menu-mobile`)
- `docs/nom` : documentation (ex. `docs/readme`)

### Commits
Messages courts en français, qui commencent par un type :
- `feat:` nouvelle fonctionnalité, par exemple `feat: ajout de la barre de recherche`
- `fix:` correction, par exemple `fix: affichage du menu sur mobile`
- `style:` CSS ou design, par exemple `style: couleurs principales`
- `docs:` documentation, par exemple `docs: mise à jour du README`

### Pull requests
- Chaque modification passe par une **pull request** vers `main`
- Relecture des changements dans GitHub Desktop avant la fusion

Le suivi détaillé se trouve dans l'onglet **Projects** du dépôt.

## Installation

1. Installer [Local](https://localwp.com) et créer un site WordPress
2. Cloner ce dépôt dans `wp-content/themes/`
3. Dans WordPress : **Apparence → Thèmes → activer « Cruelty Check Child »**
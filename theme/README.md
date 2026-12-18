# Thème WordPress « Optique de la Place »

Thème classique sur mesure (gabarits PHP, CSS et JavaScript natifs, aucun constructeur de pages, aucun framework). Style « Noir galerie », mobile d’abord, polices hébergées sur le site.

- `odlp-theme/` : le thème.
- `build-zip.sh` : fabrique `dist/odlp-theme.zip` (vérifie aussi la syntaxe PHP).
- `captures/` : captures mobile et ordinateur des trois variations d’accueil (site de test local, sans photos ni vraies données).

## 1. Fabriquer le zip

```bash
./theme/build-zip.sh
# → theme/dist/odlp-theme.zip
```

Prérequis : `zip` ou PHP (extension zip). Le dossier `dist/` n’est pas versionné.

**Avant de fabriquer le zip pour le site de test** : compléter la liste des marques dans `odlp-theme/inc/data/marques.csv` (voir §4). Sinon le thème s’installe quand même, mais sans marques.

## 2. Installer sur le WordPress d’o2switch

1. WordPress installé par Softaculous (français), connecté avec un compte administrateur.
2. **Apparence › Thèmes › Ajouter › Téléverser un thème** › choisir `odlp-theme.zip` › **Installer** › **Activer**.
3. **Réglages › Permaliens › Enregistrer**, sans rien changer (le thème règle déjà « Titre de la publication », ce clic régénère le fichier .htaccess).
4. **Apparence › Personnaliser › Optique de la Place** : variation d’accueil, photos, polices, magasin, rendez-vous.
5. **Outils › Optique de la Place** : liste de ce qui reste à compléter, import des marques.

### Ce que fait l’activation (première fois uniquement)

| Réglage | Valeur |
| --- | --- |
| Pages créées | Accueil, Rendez-vous, Marques, Lentilles, Magasin, Mentions légales, Politique de confidentialité |
| Page d’accueil | Page statique « Accueil » ; « Politique de confidentialité » déclarée comme page de confidentialité |
| Permaliens | `/%postname%/` |
| Fuseau, formats | Europe/Paris, date « 18 décembre 2026 », heure « 9h30 », semaine du lundi |
| Commentaires | Fermés partout, menu Commentaires masqué |
| Contenu d’exemple | Article « Bonjour tout le monde », « Page d’exemple » et brouillon de confidentialité supprimés, s’ils n’ont pas été modifiés |
| Moteurs de recherche | « Demander aux moteurs de ne pas indexer ce site » coché |
| Menu | « Menu principal » : Marques, Lentilles, Magasin, Rendez-vous |
| Marques | Familles créées (Créateurs, Incontournables, Enfants), marques importées depuis `inc/data/marques.csv` |

Ces réglages ne sont appliqués qu’une fois : désactiver puis réactiver le thème après la mise en ligne **ne remet pas** le site en « ne pas indexer ». Les pages manquantes et les nouvelles marques du fichier sont, elles, ajoutées à chaque activation, sans toucher à l’existant.

Le jour de la mise en ligne : **Réglages › Lecture**, décocher « ne pas indexer ».

## 3. Réglages du Customizer (choix laissés à Jules)

**Apparence › Personnaliser › Optique de la Place** (aussi dans Apparence › Optique de la Place) :

| Section | Réglages |
| --- | --- |
| Accueil | Variation A (créneau direct), B (marques) ou C (guidé « Que cherchez-vous aujourd’hui ? ») ; titre, texte, « L’esprit de la maison » |
| Style et polices | Police des petits titres et boutons : Michroma, Krona One, Syncopate, Unbounded ; police des grands titres (voir ci-dessous) ; couleur d’accent facultative (décochée = noir et blanc) |
| Photos des sections | Les 12 emplacements de la liste des photos (vertical 4:5, horizontal 3:2) + image de partage. Sans photo : repère « Photo à venir » |
| Magasin | Nom, adresse, code postal, ville, téléphone, e-mail, horaires (une ligne par jour), note, lien Google Maps, Instagram, Facebook |
| Rendez-vous | Shortcode du plugin de réservation, textes, motifs et durées |

Les informations inconnues valent `[À COMPLÉTER]` : elles s’affichent telles quelles sur le site de test (encadrées), et le site ne crée ni lien d’appel ni lien e-mail tant qu’elles ne sont pas remplies. Seule la ville (Quint-Fonsegrives) et les horaires du doc (mar–sam 9h–12h30 / 14h30–19h, « à valider avec Jules ») sont préremplis.

Pour comparer les variations sans rien enregistrer, une personne connectée peut ajouter `?variation=b` (ou `a`, `c`) à l’adresse de l’accueil.

**Police des grands titres** : la maquette utilise Cormorant Garamond, mais ses lettres accentuées (« Contrôle », « à », « ê ») se sont affichées décalées lors des essais (Chromium sous Linux, même avec le fichier servi par Google Fonts ; Android utilise le même moteur de rendu des polices). EB Garamond, très proche et sans ce défaut, est donc réglée par défaut. Cormorant reste disponible : la choisir seulement après avoir vérifié le rendu sur un téléphone.

## 4. Marques

Type de contenu **Marques** dans l’administration, champs natifs (pas d’ACF) :

- nom (titre), texte de présentation (éditeur), accroche (extrait) ;
- photo principale verticale (image mise en avant) ;
- logo, photos « En images », « À la une », site officiel, ancienne adresse sur le site actuel (fiche « Fiche de la marque ») ;
- famille : Créateurs, Incontournables, Enfants (cases à cocher) ;
- bouton **« Réserver mon essayage »** automatique : il ouvre `/rendez-vous/?essayage=<slug>&motif=lunettes`, la page affiche la marque choisie et la recopie dans le champ « remarques » du plugin de réservation quand il en a un.

Adresses : `/marques/<slug>/`. La liste est la page `/marques/` (filtrable par famille).

### Liste des 34 marques : [À COMPLÉTER]

Le site actuel (optiquedelaplace.com) n’était pas accessible depuis l’environnement où le thème a été construit : **la liste n’a pas pu être reprise automatiquement et aucune marque n’a été inventée.** Le fichier `odlp-theme/inc/data/marques.csv` contient le mode d’emploi et une ligne d’en-tête :

```
nom;slug;famille;a_la_une;ancienne_url
Nom de la marque;nom-de-la-marque;createurs;non;https://optiquedelaplace.com/…/nom-de-la-marque/
```

Le slug est la fin de l’adresse actuelle de la page marque : c’est ce qui garde la même adresse. Si l’ancien site n’utilisait pas `/marques/` devant, le fichier de redirections (dossier `redirections/`) fait le lien ; la colonne `ancienne_url` sert à le préparer.

Une fois le fichier complété : soit refaire le zip avant l’installation, soit, si le thème est déjà installé, remplacer le fichier dans `wp-content/themes/odlp-theme/inc/data/` (gestionnaire de fichiers cPanel) puis **Outils › Optique de la Place › Importer les marques**. L’import ne crée jamais de doublon.

## 5. Rendez-vous

Le plugin n’est pas encore choisi (Bookly pressenti). Après l’avoir installé, coller son shortcode (par exemple `[bookly-form]`) dans **Personnaliser › Optique de la Place › Rendez-vous**. `{marque}` et `{motif}` dans le shortcode sont remplacés par la marque et le motif choisis, si le plugin accepte un tel paramètre.

Tant que le champ est vide, ou si le shortcode n’est pas reconnu (plugin désactivé), la page Rendez-vous affiche **« Appelez-nous »** avec le téléphone du Customizer ; un message réservé aux administrateurs indique pourquoi. Avec la variation A, le module s’affiche aussi sur l’accueil sous « Les prochains créneaux » dès qu’il est en place. Le shortcode `[odlp_rendez_vous]` permet de placer le même bloc ailleurs.

Aucun champ médical : le thème ne crée aucun formulaire ; le plugin de réservation doit être réglé pour ne demander que prénom, téléphone et e-mail.

## 6. Polices

Hébergées dans `odlp-theme/assets/fonts/` (aucun appel à Google Fonts). Les .woff2 sont fournis (sous-ensemble latin, accents compris) ; on peut aussi y déposer les .ttf d’origine de Google Fonts sans les renommer. Détails : `odlp-theme/assets/fonts/LISEZMOI.md`. Seules la police de texte, la police des grands titres et la police de petits titres choisie sont chargées.

## 7. Images

Les tailles générées par WordPress sont enregistrées en **WebP** (si le serveur le permet, ce qui est le cas de GD récent). Tailles du thème : `odlp-portrait` 800 × 1000, `odlp-portrait-lg` 1600 × 2000, `odlp-landscape` 1200 × 800, `odlp-landscape-lg` 2400 × 1600. Compresser les photos avant envoi (doc : « images compressées avant envoi »).

## 8. Accessibilité et performance

- Zoom autorisé (`width=device-width, initial-scale=1`, sans `maximum-scale`).
- Contrastes noir et blanc AA ; avec une couleur d’accent, le texte des boutons passe en noir ou blanc selon la couleur.
- Lien « Aller au contenu », focus visible, barre d’onglets avec `aria-current`, animations coupées si l’appareil demande moins d’animations.
- Pas de CSS des blocs ni d’émojis externes chargés côté visiteur ; un seul CSS et un seul JS (`defer`).

## Arborescence

```
odlp-theme/
  style.css            en-tête du thème
  functions.php        chargement des modules
  inc/
    helpers.php        réglages par défaut, utilitaires, icônes
    setup.php          supports, menus, WebP, CSS dynamique, commentaires, Open Graph
    fonts.php          @font-face locales, préchargement
    customizer.php     panneau « Optique de la Place »
    cpt-marque.php     type « marque », famille, fiche (meta box)
    booking.php        module de rendez-vous et repli « Appelez-nous »
    brands-import.php  import du fichier marques.csv
    activation.php     mise en place à l’activation
    admin.php          Outils › Optique de la Place, avertissements
    data/marques.csv   liste des marques [À COMPLÉTER]
  front-page.php, template-parts/home-{a,b,c}.php, template-parts/section-*.php
  page-{rendez-vous,marques,lentilles,magasin}.php, page.php, single-marque.php, 404.php, index.php
  header.php, footer.php, template-parts/tabbar.php
  assets/css/main.css, assets/js/main.js, assets/js/admin-marque.js, assets/fonts/
```

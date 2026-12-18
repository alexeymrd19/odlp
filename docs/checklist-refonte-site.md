# Checklist refonte site Optique de la Place

Dec 16, 2026 · @Alexandre Eymard

## Notre soirée de travail avec Jules

À suivre dans l'ordre le soir où on se voit. En cas de différence avec les checklists plus bas, écrites en partie avant la réponse de l'agence (export SQL, accès admin, migration), c'est cette section qui prime.

1. **Agence** : le mail est-il parti, qu'ont-ils répondu, a-t-on le code de transfert ?
2. **Domaine et mails** : choisir registrar et messagerie, créer les boîtes, archiver les anciens mails, puis seulement basculer les MX
3. **Comptes** : passer en revue ce qui utilise contact@, les accès de l'agence et les pubs en cours
4. **Rdv** : configurer les créneaux dans son Google Agenda (types, durées, horaires)
5. **Vitrine V1** : valider les pages, les marques à afficher, les textes à refaire
6. **Photos** : trier avec le tableau ci-dessous, caler le shooting
7. **Légal** : relire les mentions légales (RPPS, médiateur, nouvel hébergeur)
8. **Cadre** : budget, date de mise en ligne, qui valide, qui maintient après

### Photos : à qui elles sont

| Photo | À qui | On la réutilise ? |
| --- | --- | --- |
| Prise par Jules ou son équipe | Lui, en principe | Oui, avec l'accord des personnes visibles |
| Visuel créé pour lui par l'agence | Lui, d'après leur mail | Oui sur le principe, remise des fichiers facturée 500 € HT |
| Faite par un photographe qu'il a payé | Souvent le photographe, sauf cession de droits | Vérifier devis ou facture |
| Contenu des bases de l'agence | L'agence | Non |
| Photos des marques | Les marques | Avec leur accord, souvent via l'espace revendeur |

À confirmer avec les CGV de l'agence, ce n'est pas un avis juridique.

## Jules, commence ici

Ton contrat avec l'agence s'arrête le **31 décembre**, et avec lui ton site, tes mails @optiquedelaplace.com et la prise de rdv en ligne. Ton nom de domaine et ton agenda Google restent à toi. On met une nouvelle vitrine en ligne avant le 23 et on fait le site complet en janvier.

### Aujourd'hui

- [ ] Envoie le mail ci-dessous à l'agence, en réponse à Philippe Leynaud (06 82 89 52 71)
- [ ] Ne touche pas aux DNS et ne résilie pas la messagerie toi-même
- [ ] Ne supprime aucun mail, on va les archiver ensemble
- [ ] Liste les services où tu es inscrit avec contact@ (Google, Meta, mutuelles, fournisseurs…)
- [ ] Regarde si une pub Facebook ou Instagram tourne encore via l'agence
- [ ] Envoie-moi le contrat et les conditions générales
- [ ] Envoie-moi logo, photos et textes que tu as déjà

### À prévoir

- 100 € HT pour le déblocage du domaine
- On refait les visuels et les textes. En option, si tu préfères garder les actuels : rachat à l'agence pour 500 € HT
- Nouvel hébergement, messagerie et gestion du domaine : à chiffrer

### Mail à envoyer à l'agence

> Objet : RE: Votre demande sur votre nom de domaine
>
> Bonjour Monsieur Leynaud,
>
> Merci pour votre retour. Je vous demande le délockage du nom de domaine optiquedelaplace.com dès aujourd'hui, aux conditions indiquées (100 € HT).
>
> Merci de me transmettre :
>
> - le code de transfert (code d'autorisation)
> - le nom du registrar actuel et les coordonnées du titulaire enregistrées
> - la zone DNS complète (A, CNAME, MX, SPF, DKIM, DMARC, TXT)
> - la liste des boîtes mail et alias existants, et les paramètres IMAP pour les archiver avant la coupure
> - la liste des accès que vous détenez sur mes comptes (Google, fiche établissement, Search Console, Analytics, Facebook, Instagram), et confirmation qu'aucune campagne publicitaire ne tournera en mon nom
>
> Pouvez-vous également m'indiquer s'il est possible de maintenir le site et la messagerie jusqu'au 31 janvier 2027, et à quel tarif ? Il s'agit d'une demande de devis, qui ne remet pas en cause ma résiliation au 31 décembre 2026.
>
> Merci de me répondre également sur \[adresse personnelle\], la messagerie du domaine pouvant être perturbée pendant le transfert.
>
> Bien cordialement,\
Jules

## Urgent : fin du contrat agence début janvier

À voir avec Jules avant tout le reste : le site, le module de rdv et peut-être les emails risquent de couper à la fin du contrat. Agence : Optique Web Services (Auxane Concept), contact@auxane-concept.com, 09 72 44 02 63. Hébergeur indiqué sur le site : Terrancle, 09 72 11 30 35.

### À demander à Jules

| Question pour Jules | Pourquoi c'est important | Réponse |
| --- | --- | --- |
| **Contrat** |  |  |
| Quelle est la date exacte de fin ? | Fixe le planning de migration | 31 décembre 2026 |
| C'est toi ou l'agence qui met fin ? | Change la marge de négociation | Jules, par recommandé du 16 septembre |
| Préavis, reconduction tacite, recommandé ? | Une date limite est peut-être déjà proche | Préavis respecté (art. 6), 2027 ne sera pas facturé |
| Tu peux m'envoyer le contrat ? | Vérifier la clause de réversibilité |  |
| À qui appartiennent le site, le thème, les textes et photos ? | Détermine ce qu'on peut emporter | Domaine et contenus créés pour Jules : à lui. Contenus des bases de l'agence : à l'agence. Admin, hébergement, base : non transmis |
| **Technique** |  |  |
| Le domaine est à quel nom ? | Sans lui, on ne peut pas rediriger le site | Jules (déblocage 100 € HT) |
| Tes mails sont gérés par qui ? | Risque de ne plus recevoir de mails | Serveur de l'agence, coupés avec le contrat |
| Quel outil gère les rdv en ligne ? | Peut être lié à l'agence | Module de l'agence, s'arrête avec le site. Agenda Google conservé |
| Combien de rdv déjà pris après janvier ? | À migrer ou à rappeler |  |
| Tes clients ont-ils un compte sur le site ? | Pages login et register présentes, données personnelles possibles |  |
| **Refonte** |  |  |
| Pourquoi refaire : le site ou l'agence ? | Refonte ou simple migration |  |
| Qu'est-ce que tu gardes, qu'est-ce que tu jettes ? | Définit le périmètre |  |
| Tu veux ajouter les marques toi-même ? | Impacte la conception du thème |  |
| Budget, date souhaitée, qui maintient après ? | Cadre le projet |  |

### À obtenir de l'agence par écrit

- [ ] Fichiers complets + export SQL
- [ ] Données de rdv, dont les rdv à venir
- [ ] Code de transfert du domaine + zone DNS
- [ ] Boîtes mail et leur contenu
- [ ] Accès WordPress admin, Search Console, Analytics
- [ ] Liste des licences incluses
- [ ] Engagement de ne rien supprimer ni couper sans accord
- [ ] Coût d'une prolongation de 1 à 3 mois

### Plan

D'après la réponse de l'agence, tout s'arrête le **31 décembre 2026**. Le domaine est à Jules (déblocage 100 € HT). Les visuels et textes seront refaits, sauf si Jules choisit de les racheter (500 € HT). L'admin, l'hébergement et la base ne seront pas transmis. Les mails et le module de rdv s'arrêtent, l'agenda Google reste à lui. Ce plan remplace la migration telle quelle, et les demandes d'export ci-dessus qui sont exclues par l'agence.

1. Aujourd'hui : demander déblocage, code de transfert, zone DNS et possibilité de prolonger d'un mois
2. Aujourd'hui : archiver les mails en IMAP et lister les comptes liés à contact@
3. Aujourd'hui : aspirer le site public (pages, images, URLs)
4. Vérifier qu'aucune campagne Facebook ou Instagram de l'agence ne tourne, puis retirer ses accès
5. Avant le 23 décembre : registrar, hébergement, messagerie (boîtes créées avant de basculer les MX)
6. Avant le 23 décembre : vitrine V1 (accueil, marques, contact, mentions légales, rdv via Google Agenda), tests et mise en ligne
7. Janvier : thème custom complet

## Audit du site actuel

[optiquedelaplace.com](https://optiquedelaplace.com) est correct, et les pages marques sont à conserver avec leurs URLs pour le SEO.

| Constat | Action |
| --- | --- |
| Site réalisé par une agence, médias dans `/uploads/mutu/` (plateforme mutualisée possible) | Vérifier que l'export tourne ailleurs |
| WordPress 6.6 | Mettre à jour |
| `maximum-scale=1.0` | Autoriser le zoom mobile |
| Pages login, register, reset dans le [plan du site](https://optiquedelaplace.com/plan-de-site/) | Vérifier leur utilité, passer en noindex |
| Contenus lentilles sur plusieurs URLs | Fusionner, avec 301 |
| « Optique de le Place » dans la meta description de [Contact](https://optiquedelaplace.com/contact/) | Corriger |
| [Mentions légales](https://optiquedelaplace.com/mentions-legales/) datées (DDASS, ADELI, Bloctel) | Mettre à jour et faire valider |
| Pas de politique de confidentialité dans le plan du site | Créer la page |
| Une trentaine de pages marques | CPT `marque` + ACF dans le thème custom |

## 1. Accès techniques

À demander avant le rdv, car retrouver les accès prend souvent plusieurs jours. Les mots de passe passent par un gestionnaire (Bitwarden, 1Password) et ne s'écrivent jamais dans ce doc.

### Nom de domaine et DNS

- [ ] Registrar (OVH, Gandi, Ionos…) et identifiants
- [ ] Domaine au nom du client, et pas de l'ancien prestataire
- [ ] Date d'expiration et renouvellement automatique
- [ ] Accès à la zone DNS (+ Cloudflare si utilisé)
- [ ] Autres domaines ou redirections existants

### Emails

- [ ] Hébergeur des emails (Google, Microsoft, OVH…)
- [ ] Liste des adresses utilisées
- [ ] Enregistrements MX, SPF, DKIM, DMARC à ne pas casser

### Hébergement

- [ ] Hébergeur, offre, date de renouvellement, qui paie
- [ ] Accès au panel (cPanel, Plesk, manager OVH)
- [ ] Accès SFTP et SSH
- [ ] Accès base de données (phpMyAdmin)
- [ ] Version de PHP et de MySQL/MariaDB
- [ ] Tâches cron en place
- [ ] Possibilité de créer un staging
- [ ] Sauvegardes existantes : où, fréquence, dernière date

### WordPress

- [ ] URL de connexion et compte **administrateur**
- [ ] Accès à la boîte mail de l'admin (reset, 2FA)
- [ ] Version de WP
- [ ] Thème actuel, thème enfant, page builder
- [ ] Liste des plugins et licences payantes
- [ ] Clés API (Maps, reCAPTCHA, SMTP)
- [ ] Liste des utilisateurs, dont ceux à supprimer

### Logs

- [ ] Logs d'erreurs PHP
- [ ] `wp-content/debug.log` s'il existe
- [ ] Logs serveur (access et error)
- [ ] Rapport Site Health (Outils > Santé du site)
- [ ] Historique de piratage, malware ou pannes

## 2. Fichiers et contenus

### Fichiers

- [ ] Copie complète du site (dont `wp-content`, `wp-config.php`, `.htaccess`)
- [ ] Dump SQL de la base
- [ ] Dépôt Git s'il existe
- [ ] Coordonnées de l'ancien développeur ou de l'agence

### Identité visuelle

- [ ] Logo en SVG ou AI (sinon PNG HD transparent)
- [ ] Couleurs et typos
- [ ] Favicon
- [ ] Supports existants : cartes, flyers, vitrophanie
- [ ] 2 ou 3 sites qu'il aime, 1 qu'il déteste

### Photos et vidéos

- [ ] Façade
- [ ] Intérieur et présentoirs
- [ ] Salle d'examen et équipements
- [ ] Portrait du gérant et de l'équipe (avec autorisation écrite)
- [ ] Photos produits : optique, solaire, enfant, sport, lentilles
- [ ] Logos des marques distribuées (avec droit d'utilisation)
- [ ] Vérifier les droits sur toutes les photos déjà en ligne

### Textes et infos boutique

- [ ] Présentation et histoire du magasin
- [ ] Services : examen de vue, lentilles, basse vision, réparations, domicile…
- [ ] Marques de montures et de verres
- [ ] Mutuelles, tiers payant, offre 100 % Santé
- [ ] Équipe et diplômes
- [ ] Adresse, téléphone, email
- [ ] Horaires, congés, fermetures exceptionnelles
- [ ] Parking et accès PMR
- [ ] FAQ : les questions qu'on lui pose en boutique

## 3. Contact, rendez-vous et référencement

### Formulaire de contact

- [ ] Email qui reçoit les demandes
- [ ] Champs souhaités
- [ ] Message de confirmation / email automatique
- [ ] SMTP pour l'envoi, anti-spam
- [ ] Pas d'upload d'ordonnance ni de question médicale (donnée de santé)

### Prise de rendez-vous

- [ ] Outil actuel (Doctolib, logiciel métier, agenda papier, rien)
- [ ] Intégration, simple lien ou solution à choisir
- [ ] Types de rdv et durée de chacun
- [ ] Créneaux, personnes disponibles
- [ ] Rappels SMS/email, annulation
- [ ] Agenda à synchroniser
- [ ] Lieu d'hébergement des données, certification HDS si données de santé

### Comptes et référencement

- [ ] Fiche Google Business Profile (propriétaire)
- [ ] Google Search Console
- [ ] Analytics (GA4, Matomo)
- [ ] Apple Plans, Bing Places, PagesJaunes
- [ ] Instagram, Facebook
- [ ] Export des URLs actuelles pour les redirections 301
- [ ] Positions et trafic actuels (référence avant refonte)
- [ ] Zones visées : Quint-Fonsegrives, Balma, Toulouse est…

## 4. Informations légales

Le plus simple est de lui demander un Kbis récent, puis de compléter avec les infos propres à sa profession. Les textes finaux sont à faire valider par lui (ou un juriste), notamment sur la publicité des opticiens.

### Mentions légales

- [ ] Raison sociale, forme juridique, capital
- [ ] SIREN/SIRET, ville du RCS
- [ ] N° de TVA intracommunautaire
- [ ] Adresse du siège, téléphone, email
- [ ] Directeur de la publication
- [ ] Nom, adresse et téléphone de l'hébergeur

### Spécifique opticien

- [ ] Diplôme et titre professionnel
- [ ] N° RPPS (ou ancien ADELI)
- [ ] Assurance RC pro
- [ ] Médiateur de la consommation
- [ ] Enseigne ou réseau : charte à respecter ?
- [ ] Promos ou prix affichés : conditions à vérifier

### RGPD et cookies

- [ ] Politique de confidentialité
- [ ] Responsable de traitement et contact
- [ ] Durée de conservation des demandes
- [ ] Liste des sous-traitants (hébergeur, outil de rdv, analytics)
- [ ] Bandeau cookies avec refus aussi simple que l'acceptation
- [ ] Info RGPD sous le formulaire
- [ ] Avis clients affichés : origine et autorisation

## 5. Pendant le rendez-vous

### Questions à lui poser

- [ ] Pourquoi refaire le site maintenant ?
- [ ] Qu'est-ce qui ne va pas sur l'actuel ?
- [ ] Action n°1 attendue d'un visiteur : appeler, prendre rdv, venir ?
- [ ] Qui sont ses clients ? Qui sont ses concurrents ?
- [ ] Quelles pages garder, supprimer, ajouter ?
- [ ] Que veut-il modifier lui-même après livraison ?
- [ ] Actus, promos ou blog ?
- [ ] Une seule langue ?

### Cadrage (même entre copains)

- [ ] Périmètre écrit : pages et fonctionnalités
- [ ] Budget ou contrepartie
- [ ] Date de mise en ligne
- [ ] Nombre d'allers-retours inclus
- [ ] Qui fournit textes et photos, et pour quand
- [ ] Qui valide
- [ ] Maintenance après livraison : qui, combien
- [ ] Qui paie domaine, hébergement, licences

### Avant de toucher à quoi que ce soit

- [ ] Backup complet fichiers + base, **restauration testée**
- [ ] Screenshots du site actuel
- [ ] Crawl des URLs (Screaming Frog)
- [ ] Score PageSpeed de départ
- [ ] Travail sur un staging en noindex, jamais en prod

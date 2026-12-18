# Optique de la Place Jules — migration technique

Dec 18, 2026 · @Alexandre Eymard

Le site, les mails et le module de rendez-vous de l’agence s’arrêtent le 31 décembre 2026 : la priorité est de sécuriser domaine et mails, puis de mettre en ligne une V1 vitrine avant le 23 décembre.

## Ce soir : installation du site de test

Objectif : un WordPress à jour chez o2switch avec le thème, invisible du public. Le domaine, les DNS et les redirections ne bougent pas ce soir.

1. **Compte o2switch** (Jules, 10 min) : offre Cloud, à son nom, carte et e-mail personnels. Choisir « j’ai déjà un nom de domaine », sans lancer de transfert. Vérifier sur la page de commande le prix de renouvellement.
2. **Connexion à cPanel** : sur ton ordinateur, avec Jules. Ses identifiants ne transitent jamais par message.
3. **Installer WordPress** : cPanel › Softaculous › WordPress. Langue français, un compte administrateur à ton nom (Jules aura le sien ensuite), mot de passe généré.
4. **Voir le site de test** : utiliser l’adresse provisoire si cPanel en propose une ; sinon, faire pointer optiquedelaplace.com vers o2switch uniquement sur ton ordinateur (fichier hosts, adresse IP du serveur indiquée dans cPanel). Le public continue de voir l’ancien site.
5. **Cacher le site de test** : le thème coche lui-même « Demander aux moteurs de recherche de ne pas indexer ce site ». Pas de mot de passe sur le dossier : avec le fichier hosts, personne d’autre ne voit le site, et un mot de passe bloquerait les tâches automatiques de WordPress.
6. **Installer le thème** : Apparence › Thèmes › Ajouter › Téléverser le fichier odlp-theme.zip › Activer. Le thème crée seul les pages (accueil, rendez-vous, lentilles, magasin, mentions légales, confidentialité), règle l’accueil et les adresses, et importe les 34 marques du site actuel, avec les mêmes adresses. Juste après : Réglages › Permaliens › Enregistrer, sans rien changer. WordPress s’installe en http ; le https viendra après la bascule.
7. **Personnaliser** : Apparence › Personnaliser › Optique de la Place : variation d’accueil (A, B ou C) et photos des sections.
8. **Boîte mail** : cPanel › Comptes de messagerie › créer la même adresse qu’aujourd’hui. Elle ne reçoit rien tant que le domaine n’a pas basculé.
9. **À faire plus tard** : polices à déposer dans le thème (assets/fonts), plugin de réservation, plugin d’envoi des e-mails (SMTP) et formulaire de contact, mentions légales à compléter.

Redirections prêtes dans le dépôt (redirections/htaccess-redirections.txt), à coller dans .htaccess le jour de la bascule seulement.

## Fiche de la soirée

À remplir avec Jules : chaque ligne laissée vide ce soir retarde le site.

### Décisions

| Sujet | Options | Choix |
| --- | --- | --- |
| Haut de l’accueil | A · créneau direct, B · marques, C · guidé |  |
| Style | Noir galerie, ou Noir + une touche de couleur (laquelle ?) |  |
| Police des petits titres | Michroma, Krona One, Syncopate, Unbounded |  |
| Motifs et durées | Contrôle 30 min, lunettes 30, lentilles 45, réglage 15 |  |
| Motifs réservables en ligne | Tous, ou certains seulement par téléphone (lentilles ?) |  |
| Horaires | Mar–sam 9h–12h30 / 14h30–19h, fermetures exceptionnelles |  |
| Plugin de réservation | Bookly, Amelia, Simply Schedule Appointments (comparatif plus bas) |  |
| Rappel au client | E-mail seul, ou SMS en plus (payant) |  |
| Adresse qui reçoit les rendez-vous | À préciser |  |
| Tiers payant et mutuelles | Afficher l’information sur le site ou non |  |
| Accès | Jules propriétaire de tout ; toi administrateur |  |

### Infos à récupérer

- [ ] SIRET, forme juridique, capital, RCS, numéro de TVA
- [ ] Numéro RPPS et diplôme de Jules
- [ ] Médiateur de la consommation auquel le magasin adhère
- [ ] Adresses mail actuelles exactes ; réglages du compte mail sur son téléphone (serveur IMAP)
- [ ] Rendez-vous déjà pris pour janvier : sont-ils dans son agenda Google ?
- [ ] Accès à la fiche Google (Maps), à Instagram et à Facebook
- [ ] Vérifier la liste des 34 marques importées (reprise du site actuel) : en retirer ou en ajouter
- [ ] Les 3 marques à mettre « à la une » et quelques lignes sur chacune
- [ ] Qui a créé le logo et les microfibres (pour retrouver la police)
- [ ] Date de la séance photo (liste ci-dessous)

### Réglages WordPress

Faits automatiquement à l’activation du thème : pages, page d’accueil, adresses, fuseau horaire de Paris, commentaires désactivés, contenu d’exemple supprimé, site masqué aux moteurs de recherche, 34 marques.

- [ ] Icône du site : Apparence › Personnaliser › Identité du site › Icône (fichier « Icone du site 512.png » fourni)
- [ ] Compte de Jules : Utilisateurs › Ajouter, rôle Administrateur (il est propriétaire du site et doit pouvoir tout régler)
- [ ] Polices : déposer les 8 fichiers .ttf de Google Fonts dans le thème (assets/fonts)
- [ ] Plugins à installer : réservation, envoi des e-mails par SMTP, formulaire de contact
- [ ] Mises à jour automatiques de WordPress et des plugins activées

Le jour de la mise en ligne : rétablir l’indexation (Réglages › Lecture), retirer la protection par mot de passe, coller les redirections, envoyer le plan du site dans la Search Console, changer le lien de rendez-vous de la fiche Google.

## Liste des photos

Chaque emplacement de la maquette attend une photo. Vertical = portrait 4:5 (environ 1600 × 2000 px) ; horizontal = paysage 3:2 (environ 2400 × 1600 px). Photos faites par Jules ou avec son accord écrit ; accord des personnes visibles.

| Photo | Où elle apparaît | Format |
| --- | --- | --- |
| Vitrine et montures | Accueil B, tête de la page Marques | Vertical |
| Façade du magasin | Section magasin, page Magasin | Vertical et horizontal |
| Intérieur du magasin | « L’esprit de la maison », page Magasin | Vertical et horizontal |
| Atelier | Page Magasin | Horizontal |
| Examen de vue | Service « Contrôle de la vue » | Vertical |
| Essayage | Service « Choisir mes lunettes » | Vertical |
| Conseil lentilles | Service lentilles, page Lentilles | Vertical |
| Réglage, ajustage | Service « Ajustage ou réparation » | Vertical |
| Une photo par marque | Cartes et page de chaque marque (les 3 « à la une » d’abord) | Vertical |
| 3 photos par marque à la une | « En images » sur la page de la marque | Horizontal |

## Calendrier

| Échéance | Opération | Responsable | Bloquant |
| --- | --- | --- | --- |
| Dès aujourd’hui | Mail à l’agence : déverrouillage, code de transfert, zone DNS, liste des boîtes, paramètres IMAP | Jules | Oui |
| Avant le 22 déc. | Choisir hébergeur + boîte mail, créer le compte au nom de Jules | Jules + moi | Oui |
| Avant le 22 déc. | Archiver les mails @optiquedelaplace.com (IMAP) | Moi | Oui |
| 22 déc. | Installer WordPress en staging (noindex), thème V1 vitrine | Moi | Non |
| 23 déc. | Mettre en ligne la V1 : accueil, marques, lentilles, contact, RDV | Moi + Jules | Non |
| 23–30 déc. | Transfert du domaine, bascule DNS, recréation des boîtes mail | Moi | Oui |
| 31 déc. | Fin du contrat agence : site, mails et module de RDV s’arrêtent | Agence | — |
| Janvier 2027 | Thème sur mesure complet, contenus et photos définitifs, redirections 301 | Moi | Non |

## Risques et parades

Le vrai risque du 1er janvier n’est pas le site : c’est la zone DNS. Si elle est hébergée chez l’agence, sa fermeture coupe le site ET les mails, même si le domaine appartient à Jules.

| Risque | Conséquence | Parade |
| --- | --- | --- |
| Zone DNS gérée par l’agence | Site et mails coupés le 1er janvier | Obtenir avant le 31 soit le transfert, soit le changement des serveurs DNS vers o2switch ; relever la zone complète avant |
| Transfert du domaine lent | Un transfert prend en général jusqu’à 5 jours après le code | Demander le code d’ici lundi 21 ; sinon, prolongation jusqu’au 31 janvier (devis demandé) |
| Agence lente sur les accès mail | Anciens mails perdus | Jules lit déjà ses mails : ses réglages téléphone donnent le serveur IMAP, et il connaît son mot de passe. On copie avec Thunderbird sur un ordinateur, sans attendre l’agence |
| Rendez-vous déjà pris pour janvier | Clients oubliés quand le module s’arrête | Vérifier ce soir qu’ils sont dans l’agenda Google de Jules |
| Fiche Google (Maps) | Le bouton de rendez-vous pointe vers l’ancien module | Vérifier qui gère la fiche ; changer le lien le jour de la bascule |
| Décembre chargé en magasin | Peu de temps de Jules pour valider | Une seule soirée de décisions, puis validation sur le site de test en 20 minutes |

## Domaine et DNS

Le domaine appartient à Jules ; l’agence facture 100 € HT pour le déverrouiller. Le transfert est le point unique qui conditionne tout le reste.

1. Obtenir de l’agence le déverrouillage et le code de transfert (EPP/auth code), le nom du registrar et le titulaire déclaré.
2. Relever la zone DNS complète avant toute modification : A, CNAME, MX, SPF, DKIM, DMARC, TXT de vérification (Google, Search Console).
3. Baisser le TTL à 300 s la veille de la bascule.
4. Lancer le transfert chez le registrar choisi, au nom et à l’e-mail de Jules (jamais le mien).
5. Si le transfert dépasse le 31 décembre : demander une prolongation du site et des mails jusqu’au 31 janvier 2027 (devis demandé dans le mail à l’agence).

Jules garde le compte Google (agenda, Search Console, Analytics) : vérifier à qui appartiennent les propriétés avant le 31.

## Mails

Les boîtes @optiquedelaplace.com s’arrêtent avec le contrat.

1. Lister les boîtes et les comptes rattachés à contact@ (Google, réseaux sociaux, fournisseurs).
2. Récupérer les paramètres IMAP/SMTP auprès de l’agence.
3. Archiver chaque boîte en entier (imapsync vers la nouvelle boîte, ou export mbox), puis vérifier le nombre de messages par dossier.
4. Créer la nouvelle boîte chez l’hébergeur ou un service mail dédié, sur le même domaine, avec SPF, DKIM et DMARC.
5. Prévenir les contacts clés du changement éventuel d’adresse et mettre à jour les comptes liés à contact@.

Ordre pour ne rien perdre, même adresse avant et après :

1. Soir de l’ouverture du compte : créer chez o2switch la boîte avec la même adresse que l’actuelle.
2. Dès que l’agence donne l’identifiant, le mot de passe et le serveur IMAP de l’ancienne boîte : copier tous les anciens mails vers la nouvelle, avant le 31 décembre.
3. Jour de la bascule du domaine : modifier la réception (enregistrements MX) pour que les nouveaux mails arrivent chez o2switch.
4. Reconfigurer le téléphone de Jules pour lire la nouvelle boîte.
5. Si l’agence tarde : demander à Jules de faire suivre ses mails vers une adresse personnelle jusqu’à la fin du mois, et relancer avec une date limite (lundi 21 décembre).

## Hébergement et staging

Hébergeur européen au nom de Jules (o2switch ou Infomaniak envisagés ; tarifs à vérifier avant de choisir). Critères : serveurs UE, PHP 8.2+, sauvegardes quotidiennes, SSH, certificat TLS automatique, boîte mail incluse.

| Élément | Choix |
| --- | --- |
| Environnements | Site de test sur le domaine, visible seulement depuis ton ordinateur (fichier hosts), masqué aux moteurs |
| Déploiement | Thème versionné dans Git, déploiement par SFTP/SSH ; contenus et réglages jamais écrasés |
| Sauvegardes | Quotidiennes chez l’hébergeur + export hebdomadaire hors serveur |
| Accès | Comptes admin personnels ; Jules propriétaire du contrat hébergeur |
| Récupération de l’existant | Export WXR + dossier uploads si l’agence les fournit ; sinon recréation (contenus et visuels refaits) |

## Hébergeur retenu : o2switch

Choix : o2switch, pour la simplicité — un seul tableau de bord (cPanel) pour le site, les mails, les sauvegardes et le domaine, WordPress installé en quelques clics (Softaculous), et un compte au nom de Jules. Prix relevés le 17–18 décembre 2026, hors taxes.

| Critère | o2switch Cloud | OVHcloud Perso | Infomaniak Web |
| --- | --- | --- | --- |
| Prix HT/mois | 1,86 € la 1re année ; renouvellement : 7 € selon l’un des avis, 16 € selon deux autres pages — à confirmer | 2,99 € ([page OVHcloud](https://www.ovhcloud.com/fr/web-hosting/compare/)) | dès 10,91 CHF ([page Infomaniak](https://www.infomaniak.com/fr/hebergement/tarifs-et-caracteristiques)) |
| Mails | Boîtes illimitées | 10 | 1 adresse incluse |
| Sauvegardes | Quotidiennes, 30 à 60 jours (chiffres incohérents selon les sources) | Automatiques, jusqu’à 30 jours | Quotidiennes, 7 jours |
| SSH | Non confirmé | Non indiqué | Oui |
| WordPress | Installation en quelques clics | Non vérifié | Installation automatique |
| Support | Français, téléphone lun–ven 9h–18h | Non vérifié | Non vérifié |
| Domaine | Offert la 1re année | Offert la 1re année (Perso) | Non inclus |

Avant de payer : confirmer sur la page de commande le prix de renouvellement réel et les options de sauvegarde, et choisir “j’ai déjà un nom de domaine”. Sources secondaires : [Futura](https://www.futura-sciences.com/conso/comparateur-hebergement-web/avis-o2switch/), [Clubic](https://www.clubic.com/bons-plans-615235-hebergement-web-a-moins-de-2-ht-par-mois-ce-que-comprend-vraiment-l-offre-cloud-d-o2switch.html) (contenus partenaires).

## Stack WordPress

La maquette HTML (3 variations) n’est qu’une référence de design : tout est reconstruit en thème WordPress sur mesure, effets en CSS et JavaScript natif.

| Besoin | Mise en œuvre WordPress |
| --- | --- |
| Thème | Thème classique sur mesure, gabarits PHP, CSS/JS sans framework lourd ; polices hébergées en local (RGPD) |
| Marques | Type de contenu “marque” : nom, logo, textes, photos, famille (créateurs, incontournables, enfants), bouton “Réserver mon essayage” ; Jules en ajoute depuis l’admin (champs ACF ou natifs) |
| Pages | Accueil, marques, lentilles, verres, contact, mentions légales, confidentialité |
| Prise de RDV | Plugin de réservation (Amelia, Bookly, Simply Schedule Appointments, Latepoint à comparer ; tarifs des options agenda Google et SMS non vérifiés) |
| Motifs et durées | Contrôle de la vue 30 min, Choisir mes lunettes 30, Lentilles 45, Ajustage 15 ; ouvert mar–sam 9h–12h30 / 14h30–19h (à valider avec Jules) |
| E-mails automatiques | Confirmation au client, notification à Jules, rappel ; envoi par SMTP authentifié (SPF/DKIM) pour éviter les spams |
| Formulaire de contact | Plugin léger, protection anti-spam sans cookie, envoi via le même SMTP |
| RGPD | Collecter seulement prénom, téléphone, e-mail ; aucun champ médical ; politique de confidentialité ; hébergement UE |
| Performance et accessibilité | Images WebP, zoom mobile autorisé (le site actuel le bloque), contrastes noir et blanc AA |

## Décisions techniques

Principe : le moins d’outils possible, tous au nom de Jules, et rien qui dépende d’une agence. Chaque plugin ajouté est une mise à jour de plus à suivre.

| Sujet | Recommandation | Pourquoi | Statut |
| --- | --- | --- | --- |
| Hébergement | o2switch, offre Cloud, au nom de Jules | Un seul tableau de bord (cPanel), mails inclus, serveurs en France | Décidé |
| Domaine et DNS | Transférer le domaine chez o2switch | Domaine, DNS, site et mails au même endroit, une seule facture | Proposé |
| Mails | Boîtes o2switch incluses, lues sur le téléphone de Jules | Pas d’abonnement en plus ; configurer les enregistrements SPF, DKIM et DMARC avec l’outil de délivrabilité de cPanel | Proposé |
| Construction du site | Thème sur mesure, contenu des pages dans l’éditeur de WordPress, sans constructeur de pages | Site léger et rapide ; Jules modifie textes, photos et marques sans casser la mise en page | Décidé |
| Prise de rendez-vous | Dépend de la messagerie de Jules : mails chez o2switch → Bookly Pro (environ 39 $/an, synchro Google Agenda), LatePoint en plan B ; mails chez Google Workspace → pages de réservation de Google Agenda possibles | Compte Google gratuit : une seule page de réservation, rappels e-mail non inclus (Google One ou Workspace). Plugin : intégré au design du site, motif et marque préremplis | À trancher ce soir |
| Envoi des e-mails du site | Un plugin SMTP (par exemple WP Mail SMTP) branché sur la boîte o2switch | Sans lui, les confirmations de rendez-vous risquent de finir en spam | Proposé |
| Formulaire de contact | Un plugin léger (par exemple Contact Form 7), anti-spam sans service Google | Un seul formulaire, page Magasin ; pas de cookie à déclarer | Proposé |
| Référencement | Plan du site et aperçus de partage fournis par WordPress et le thème ; Search Console ; pas de plugin au départ | Un plugin de référencement pourra venir plus tard si besoin | Proposé |
| Mesure d’audience | Aucune au départ (Search Console seulement) | Pas de bandeau cookies à gérer ; à revoir si Jules veut des chiffres | Proposé |
| Performance | L’accélération WordPress incluse chez o2switch, images compressées avant envoi, polices sur le site | Pas de plugin de cache en plus | Proposé |
| Sécurité | Identifiants nominatifs (pas « admin »), double authentification, limitation des tentatives de connexion, mises à jour automatiques | Le minimum pour un site vitrine | Proposé |
| Sauvegardes | Sauvegardes automatiques de l’hébergeur + export avant chaque grosse modification | Retour arrière possible en quelques minutes | Proposé |
| Code et déploiement | Code sur GitHub (dépôt privé), thème installé par zip ; plus tard, déploiement Git depuis cPanel | Historique de chaque modification, rien ne se perd | Proposé |
| Redirections | Fichier .htaccess (règles prêtes) plutôt qu’un plugin | Plus rapide, une seule fois au moment de la bascule | Proposé |

Les noms de plugins sont des exemples courants à confirmer au moment de l’installation.

## Plugin de réservation : comparatif

Prix relevés le 17–18 décembre 2026 sur les pages officielles, en dollars, par an et pour 1 site, TVA en sus. Les prix d’introduction passent au tarif normal au renouvellement.

| Plugin | Prix (1 site) | Sync Google Agenda | SMS | Gratuit |
| --- | --- | --- | --- | --- |
| [Bookly](https://www.booking-wp-plugin.com/pricing) | Pro 39 $/an | Incluse | Incluse, paiement à l’usage via Bookly Cloud (tarif par SMS non affiché) | Oui, même liste de fonctions, support communautaire |
| [Amelia](https://wpamelia.com/pricing/) | Pro 149 $/an (5 sites), Elite 259 $/an ; Starter et Standard : prix non affichés | Incluse dans toutes les formules | Non listé | Non |
| [Simply Schedule Appointments](https://simplyscheduleappointments.com/pricing/) | Plus 99 $/an, Professional 199 $/an | Incluse dès Plus | Professional et au-dessus | Oui, contenu non confirmé |
| [LatePoint](https://wordpress.org/plugins/latepoint/) | Prix non publié sur la page consultée | Version Pro | Version Pro | Oui : rendez-vous illimités, e-mails, paiements |

Points à retenir :

- Bookly est le moins cher sur le papier et inclut agenda et SMS. Un SMS de rappel n’est pas indispensable : le rappel par e-mail suffit pour la V1.
- Dans Bookly, les SMS passent par le service cloud de l’éditeur : à mentionner dans la politique de confidentialité si on les active.
- Le tarif d’Amelia est ambigu sur la page (valeurs “1 $” parasites) : à confirmer avant d’acheter.
- Pour chaque plugin, on teste d’abord en staging : e-mails au client et à Jules, motifs et durées, créneaux mar–sam, annulation et report par le client.

## Redirections et SEO

Le fichier “Redirections V1.csv” associe chaque ancienne URL à sa cible : 302 tant qu’une page n’est pas recréée, 301 une fois en ligne, 410 pour les pages de connexion et d’inscription à retirer de l’index.

- Avant la bascule : exporter la liste des URL indexées (sitemap + Search Console) et compléter le CSV.
- Staging : noindex et mot de passe ; retirer le noindex le jour J seulement.
- Après la bascule : envoyer le nouveau sitemap, vérifier la propriété Search Console, corriger la balise du contact (“Optique de le Place”).
- Les pages marque (35 marques listées, 4 sans lien) gardent leur URL quand elles existent encore.
- Mettre à jour la fiche Google Business Profile et les annuaires avec l’adresse du nouveau site.

## Bascule et retour arrière

1. La veille : sauvegarde complète du site de staging, TTL à 300 s, nouvelle boîte mail testée.
2. Jour J : changer les enregistrements A/CNAME vers le nouvel hébergeur, conserver les MX tant que les mails ne sont pas migrés, activer le TLS.
3. Contrôles : pages clés, formulaire de contact, réservation de bout en bout (mails client et Jules reçus), redirections, mobile.
4. Retour arrière : remettre les anciens enregistrements DNS relevés ; possible tant que l’agence maintient l’ancien site, donc avant le 31 décembre.

## Points ouverts

- [ ] Réponse de l’agence : code de transfert et zone DNS
- [ ] Choix de l’hébergeur et du plugin de réservation (tarifs à vérifier)
- [ ] Photos réelles (façade, intérieur, montures, équipe) avec droits
- [ ] Logo haute définition et polices exactes
- [ ] Validation par Jules : variation A, B ou C, motifs, durées, textes
- [ ] Mentions légales à mettre à jour (RPPS, médiateur, hébergeur) et politique de confidentialité
- [ ] Vérifier qu’aucune campagne Facebook ou Instagram n’est encore gérée par l’agence

## Direction artistique reçue (dossier DA ODLP)

Le dossier fourni par Jules contient les logos vectoriels, les déclinaisons sociales et les microfibres ; la maquette utilise désormais le vrai logo (SVG).

| Élément | Fichiers | Usage prévu |
| --- | --- | --- |
| Logos | SVG : logo, logo blanc, logo noir, bloc marque ; PNG : mêmes variantes + bloc marque vertical ; planche mère .ai | En-tête du site (bloc marque blanc sur fond noir), favicon à tirer du pictogramme seul |
| Réseaux sociaux | Vignettes ODLP noire et blanche (PNG 3781 px) | Image de partage (Open Graph), avatar Google Business Profile |
| Microfibres | Fichiers .ai et PDF (2 versions) | Motifs de la marque ; PDF en Courier, pas de police de marque à en tirer |

Police du logo : lettres larges géométriques, non identifiée. À demander à Jules ou à l’agence qui a conçu l’identité ; en attendant, Michroma est un substitut proche. Aucune charte de couleurs fournie : noir et blanc uniquement.

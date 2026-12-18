# Réservation en ligne : Bookly (plan B : LatePoint)

Procédure pas à pas pour installer et régler la prise de rendez-vous sur le site de test (staging), puis la vérifier avant la mise en ligne.

> **À lire avant de commencer**
>
> - Le choix du plugin n’est pas encore tranché par Jules (fiche de la soirée). Cette procédure suit la recommandation du doc technique : **Bookly** si les mails restent chez o2switch, **LatePoint** en plan B (partie 10).
> - Les motifs, durées, horaires et motifs réservables en ligne sont **à valider par Jules**. Les valeurs ci-dessous sont celles du doc technique.
> - Aucune donnée de santé n’est demandée : **prénom, téléphone, e-mail**, et c’est tout.
> - Toute valeur propre au magasin est marquée **[À COMPLÉTER]**. Aucun mot de passe ne s’écrit dans ce dépôt.

## Ce qui n’a pas pu être vérifié

Les pages officielles (booking-wp-plugin.com, wordpress.org, latepoint.com) n’étaient pas joignables depuis l’environnement où cette procédure a été rédigée (18 décembre 2026). Tout ce qui suit sur les prix, les noms de menus et les fonctions vient du comparatif du doc technique (prix relevés les 17–18 décembre) ou de la connaissance générale des plugins. **À contrôler au moment de l’installation :**

| Point | Ce qu’on suppose | Où vérifier |
| --- | --- | --- |
| Prix de Bookly Pro | 39 $/an pour 1 site (doc technique), TVA en sus, prix d’introduction | https://www.booking-wp-plugin.com/pricing |
| Synchro Google Agenda | Incluse dans Bookly Pro, absente de la version gratuite | Même page |
| Rappels programmés (la veille) | Version Pro | Même page, ou Bookly › Notifications e-mail après installation |
| Champs personnalisés (« Marque à essayer ») | Version Pro | Même page |
| Report du rendez-vous par le client | Peut demander un module complémentaire payant (espace client) | Même page ; sinon voir partie 6, solution sans module |
| Limites de la version gratuite | Nombre d’employés et de prestations limité | https://wordpress.org/plugins/bookly-responsive-appointment-booking-tool/ |
| Attributs du code court (`service_id`, `hide`) | Existent dans Bookly | Générateur de code court de Bookly (bouton dans l’éditeur de page) |
| LatePoint : prix Pro, synchro Google | Prix non publié ; synchro en Pro (doc technique) | https://latepoint.com et https://wordpress.org/plugins/latepoint/ |

Les noms de menus cités ici sont ceux de l’interface en français ; s’ils diffèrent légèrement, chercher l’équivalent anglais entre parenthèses.

## Valeurs de départ (à valider par Jules)

| Réglage | Valeur proposée | Validé par Jules |
| --- | --- | --- |
| Contrôle de la vue | 30 min | [À COMPLÉTER] |
| Choisir mes lunettes | 30 min | [À COMPLÉTER] |
| Lentilles | 45 min | [À COMPLÉTER] |
| Ajustage ou réparation | 15 min | [À COMPLÉTER] |
| Motifs réservables en ligne | Tous (lentilles peut-être par téléphone seulement) | [À COMPLÉTER] |
| Horaires | Mardi au samedi, 9h–12h30 et 14h30–19h ; fermé dimanche et lundi | [À COMPLÉTER] |
| Fermetures exceptionnelles | [À COMPLÉTER] (congés, jours fériés) | [À COMPLÉTER] |
| Délai minimum avant un rendez-vous | 2 heures | [À COMPLÉTER] |
| Réservation possible jusqu’à | 60 jours à l’avance | [À COMPLÉTER] |
| Annulation par le client jusqu’à | 2 heures avant | [À COMPLÉTER] |
| Rappel au client | E-mail la veille à 18h ; SMS non activé (payant, décision ouverte) | [À COMPLÉTER] |
| Adresse qui reçoit les rendez-vous | [À COMPLÉTER] (adresse du magasin, @optiquedelaplace.com) | [À COMPLÉTER] |

## 1. Prérequis

1. WordPress installé en staging et thème activé (doc technique, « Ce soir »).
2. **WP Mail SMTP réglé et testé** (voir `emails-smtp.md`, partie 4). Sans lui, les confirmations partent mal ou finissent en spam.
3. Une **adresse de test personnelle** pour jouer le client : [À COMPLÉTER]. Ne pas utiliser une adresse @optiquedelaplace.com pour les tests avant la bascule des MX : le serveur o2switch croit déjà gérer ce domaine et garderait le mail dans la nouvelle boîte (voir `emails-smtp.md`, « Routage des e-mails »).
4. Fuseau horaire de WordPress : Réglages › Général › Fuseau horaire = **Paris** (le thème le règle déjà ; vérifier). Format de date `j F Y`, heure `G\hi` (affiche « 14h30 »).

## 2. Installer Bookly

1. Extensions › Ajouter › chercher **Bookly** (éditeur : Bookly) › Installer › Activer. C’est la base gratuite.
2. Acheter Bookly Pro **au nom et avec l’e-mail de Jules** (sa carte, son compte) sur la page officielle. Prix à confirmer, voir tableau plus haut. Noter où est rangée la clé de licence : [À COMPLÉTER] (gestionnaire de mots de passe de Jules, jamais dans ce dépôt).
3. Installer le module Pro selon les instructions reçues par e-mail (Extensions › Ajouter › Téléverser, ou bouton « Bookly Pro » dans le menu Bookly), puis saisir la clé dans Bookly › Paramètres › Licence (ou Bookly › Modules).
4. Si Bookly propose un assistant de démarrage, le passer (« Ignorer ») : on règle tout à la main ci-dessous, pour savoir ce qui est réglé.
5. Activer les mises à jour automatiques de Bookly : Extensions › colonne « Mises à jour auto » › Activer.

## 3. Paramètres généraux

Bookly › Paramètres (Settings).

### Général

| Réglage | Valeur |
| --- | --- |
| Durée d’un créneau (Time slot length) | 15 min (permet de caser les ajustages de 15 min) |
| Délai minimum avant réservation (Minimum time requirement prior to booking) | 2 h [À VALIDER] |
| Délai minimum avant annulation (prior to canceling) | 2 h [À VALIDER] |
| Nombre de jours ouverts à la réservation (Number of days available for booking) | 60 [À VALIDER] |
| Afficher les créneaux à l’heure du client | Non (tout le monde est à Paris) |
| Statut par défaut d’un nouveau rendez-vous | Approuvé (confirmation immédiate) |

### Entreprise (Company)

| Champ | Valeur |
| --- | --- |
| Nom | Optique de la Place |
| Adresse | [À COMPLÉTER] (adresse du magasin, Quint-Fonsegrives) |
| Téléphone | [À COMPLÉTER] |
| Site | https://optiquedelaplace.com |
| Logo | Logo noir (dossier DA), pour les e-mails |

### Clients (Customers)

| Réglage | Valeur | Pourquoi |
| --- | --- | --- |
| Créer un compte WordPress pour chaque client | **Non** | Pas de comptes clients à gérer ni à protéger |
| Séparer le nom en prénom et nom | **Non** | On ne demande que le prénom : le champ « Nom » unique est renommé « Prénom » (partie 5) |
| Téléphone obligatoire | Oui | |
| E-mail obligatoire | Oui | |
| Champ « Notes » / commentaire libre | **Masqué** | Évite qu’un client y écrive des informations médicales |
| Date de naissance, adresse postale | **Masqués** | Non nécessaires |

### Rendez-vous et annulation

| Réglage | Valeur |
| --- | --- |
| Page après annulation réussie | Page « Rendez-vous » du site (ou une page « Rendez-vous annulé » simple) |
| Page si l’annulation est refusée (délai dépassé) | Même page, avec le téléphone du magasin |
| Page après confirmation | Rester sur le formulaire (étape « Terminé ») |

### Calendrier

Semaine qui commence le **lundi**, affichage 24 h.

### Paiements

**Aucun paiement en ligne** : désactiver « Paiement sur place » ou le laisser seul, sans autre moyen de paiement. Aucune extension de paiement à installer.

### SMS

Ne rien activer pour la V1 (décision ouverte, payant, données envoyées au service cloud de l’éditeur). Si Jules le demande plus tard : l’ajouter à la politique de confidentialité avant de l’activer.

## 4. L’opticien, les horaires et les motifs

### 4.1 Employé (Staff member)

Bookly › Employés › Ajouter :

1. Nom : **Jules** (ou le nom affiché au magasin, [À COMPLÉTER]). E-mail : [À COMPLÉTER] (adresse qui reçoit les rendez-vous). Téléphone : [À COMPLÉTER].
2. Visibilité : Public.
3. Onglet **Horaires** (Schedule) :

| Jour | Matin | Pause | Après-midi |
| --- | --- | --- | --- |
| Lundi | Repos | | |
| Mardi | 9h00–12h30 | 12h30–14h30 | 14h30–19h00 |
| Mercredi | 9h00–12h30 | 12h30–14h30 | 14h30–19h00 |
| Jeudi | 9h00–12h30 | 12h30–14h30 | 14h30–19h00 |
| Vendredi | 9h00–12h30 | 12h30–14h30 | 14h30–19h00 |
| Samedi | 9h00–12h30 | 12h30–14h30 | 14h30–19h00 |
| Dimanche | Repos | | |

   Dans Bookly : régler chaque jour sur 9h00–19h00, puis ajouter une **pause** (Break) de 12h30 à 14h30. Bookly ne propose pas de créneau qui déborde sur la pause ou après 19h (un rendez-vous lentilles de 45 min commence au plus tard à 18h15).
4. Onglet **Jours de congé** (Days off) : saisir les fermetures exceptionnelles et jours fériés : [À COMPLÉTER]. Cocher « Chaque année » pour les fériés à date fixe (1er janvier, 1er mai, 8 mai, 14 juillet, 15 août, 1er novembre, 11 novembre, 25 décembre) s’ils tombent un jour ouvré et que le magasin ferme.
5. Onglet **Prestations** : cocher les 4 prestations créées ci-dessous.

### 4.2 Prestations (Services)

Bookly › Prestations › Ajouter, une par motif. Pas de catégorie (un seul magasin). Prix : laisser vide ou 0 et **masquer le prix** (Apparence, partie 5).

| Titre affiché | Durée | Couleur (agenda) | Identifiant pour l’adresse (`motif=`) | Visibilité | ID Bookly |
| --- | --- | --- | --- | --- | --- |
| Contrôle de la vue | 30 min | Noir | `controle` | Public | [À COMPLÉTER] |
| Choisir mes lunettes | 30 min | Gris foncé | `lunettes` | Public | [À COMPLÉTER] |
| Lentilles | 45 min | Gris moyen | `lentilles` | Public, ou **Privé** si Jules veut ces rendez-vous par téléphone seulement | [À COMPLÉTER] |
| Ajustage ou réparation | 15 min | Gris clair | `ajustage` | Public | [À COMPLÉTER] |

Pour chaque prestation :

- **Temps tampon après** (Padding time after) : 0 par défaut ; mettre 5 min si Jules veut souffler entre deux clients [À VALIDER].
- **Capacité** : 1 (un client à la fois).
- **Description** courte (affichée au client), sans terme médical :
  - Contrôle de la vue : « Vérification de votre vue en magasin, pour adapter vos verres. »
  - Choisir mes lunettes : « Essayage et conseil sur les montures, avec la marque de votre choix. »
  - Lentilles : « Conseil, adaptation et suivi de vos lentilles. »
  - Ajustage ou réparation : « Réglage, nettoyage ou petite réparation de vos lunettes. »
- Noter l’**ID** affiché dans la liste (colonne ID ou en survolant la ligne) dans le tableau ci-dessus : il sert au préremplissage (partie 7).

> Contrôle de la vue : vérifier avec Jules les conditions réglementaires (ordonnance de moins de X ans, etc.) et, s’il le souhaite, les écrire dans la description. Ne jamais demander l’ordonnance ni une information de santé dans le formulaire.

## 5. Le formulaire côté client (Apparence)

Bookly › Apparence (Appearance). Couleur principale : **#000000** (noir galerie). Contraste du texte du bouton : blanc sur noir.

Étapes à garder : **Prestation › Date et heure › Coordonnées › Terminé**. Désactiver « Extras », « Panier », « Répétition », « Paiement » si ces étapes apparaissent.

| Élément | Texte à saisir |
| --- | --- |
| Titre étape 1 | Le motif |
| Titre étape 2 | Le créneau |
| Titre étape 3 | Vos coordonnées |
| Titre étape 4 | C’est noté |
| Liste des prestations | « Motif de la visite » |
| Liste des employés | Masquée (un seul opticien) |
| Afficher le prix | Non |
| Afficher la durée | Oui |
| Libellé du champ Nom | **Prénom** |
| Libellé du champ Téléphone | Téléphone |
| Libellé du champ E-mail | E-mail |
| Pays par défaut du téléphone | France (+33) |
| Texte d’introduction de l’étape 3 | « Nous vous demandons seulement votre prénom, votre téléphone et votre e-mail, pour confirmer le rendez-vous et vous prévenir en cas de changement. » |
| Texte de l’étape « Terminé » | « Merci {client_name}, votre rendez-vous « {service_name} » est réservé le {appointment_date} à {appointment_time}. Un e-mail de confirmation vient de vous être envoyé. » |
| Bouton suivant / précédent | Continuer / Retour |

**Champ personnalisé « Marque à essayer »** (Bookly › Champs personnalisés, Custom Fields, version Pro) :

- Type : texte sur une ligne. Libellé exact : **Marque à essayer (facultatif)**. Non obligatoire.
- Rattaché à la prestation « Choisir mes lunettes » seulement (si l’option « lier aux prestations » existe ; sinon pour toutes).
- C’est ce champ que l’extension de préremplissage remplit (partie 7). Il ne faut créer **aucun autre** champ personnalisé.

**Mention sous le formulaire** (texte d’information RGPD, à mettre dans l’étape 3, ou dans la page « Rendez-vous » sous le code court) :

> Vos prénom, téléphone et e-mail servent uniquement à gérer votre rendez-vous (confirmation, rappel, annulation). Ils sont conservés [À COMPLÉTER : durée, par exemple 12 mois après le rendez-vous] puis supprimés, et ne sont jamais transmis à des tiers en dehors de nos prestataires techniques (hébergement o2switch en France, agenda Google du magasin). N’indiquez aucune information médicale. Vous pouvez demander l’accès, la rectification ou la suppression de vos données à [À COMPLÉTER : adresse e-mail du magasin]. En savoir plus : [politique de confidentialité](/confidentialite/).

À aligner avec la politique de confidentialité (dossier `legal/`, tâche séparée).

## 6. E-mails de confirmation, de rappel, d’annulation et de report

Bookly › Notifications e-mail.

### 6.1 Réglages d’envoi

| Réglage | Valeur |
| --- | --- |
| Nom de l’expéditeur | Optique de la Place |
| Adresse de l’expéditeur | La même que celle de WP Mail SMTP : [À COMPLÉTER] (voir `emails-smtp.md`) |
| Format | HTML |
| Répondre à (Reply-To) client | Adresse du magasin, pour que le client puisse répondre |
| Copie à l’administrateur | Non (Jules reçoit déjà sa notification, ci-dessous) |

> **Codes de remplacement** : les codes entre accolades ci-dessous (`{client_name}`, `{service_name}`, etc.) sont ceux de Bookly tels qu’on les connaît. La liste exacte est affichée sous l’éditeur de chaque modèle : **la vérifier et corriger les codes qui diffèrent** avant d’enregistrer. Le champ « Nom » ayant été renommé « Prénom », `{client_name}` contient le prénom.

### 6.2 Confirmation au client (nouveau rendez-vous, statut Approuvé)

Activer. Destinataire : client.

**Objet :** Votre rendez-vous chez Optique de la Place le {appointment_date}

```
Bonjour {client_name},

Votre rendez-vous est confirmé :

  Motif : {service_name}
  Date : {appointment_date}
  Heure : {appointment_time}
  Durée : {service_duration}
  {custom_fields}

Adresse : {company_address}
Téléphone : {company_phone}

Un empêchement ? Vous pouvez annuler en un clic jusqu’à 2 heures avant :
{cancel_appointment_url}

Pour changer d’horaire, annulez puis choisissez un nouveau créneau sur
https://optiquedelaplace.com/rendez-vous/ , ou appelez-nous.

À bientôt,
Jules, Optique de la Place
```

### 6.3 Notification à Jules (nouveau rendez-vous)

Activer. Destinataire : employé (Jules) et/ou adresse qui reçoit les rendez-vous : [À COMPLÉTER].

**Objet :** Nouveau rendez-vous : {service_name}, {appointment_date} à {appointment_time}

```
Nouveau rendez-vous pris en ligne.

  Motif : {service_name}
  Date : {appointment_date} à {appointment_time}
  Client : {client_name}
  Téléphone : {client_phone}
  E-mail : {client_email}
  {custom_fields}

Le rendez-vous est déjà dans votre agenda Google (si la synchronisation est active).
```

### 6.4 Rappel au client la veille

Notification programmée (Scheduled / « Rappel de rendez-vous »), envoyée **1 jour avant à 18h00** [À VALIDER]. Destinataire : client.

**Objet :** Rappel : votre rendez-vous demain à {appointment_time}

```
Bonjour {client_name},

Petit rappel : nous vous attendons demain, {appointment_date} à {appointment_time},
pour « {service_name} ».

Adresse : {company_address}
Téléphone : {company_phone}

Un empêchement ? Merci d’annuler ici pour libérer le créneau :
{cancel_appointment_url}

À demain,
Optique de la Place
```

Les notifications programmées ont besoin d’une **tâche planifiée qui tourne vraiment** (voir 6.7).

### 6.5 Annulation (client et Jules)

Activer « Rendez-vous annulé » pour le client et pour l’employé.

Client — **Objet :** Votre rendez-vous du {appointment_date} est annulé

```
Bonjour {client_name},

Votre rendez-vous « {service_name} » du {appointment_date} à {appointment_time}
est bien annulé.

Pour en reprendre un : https://optiquedelaplace.com/rendez-vous/
ou par téléphone au {company_phone}.

Optique de la Place
```

Jules — **Objet :** Annulation : {client_name}, {appointment_date} à {appointment_time}

```
Le rendez-vous suivant a été annulé :

  Motif : {service_name}
  Date : {appointment_date} à {appointment_time}
  Client : {client_name} ({client_phone})

Le créneau est de nouveau libre en ligne.
```

### 6.6 Report

Deux cas, selon ce qu’offre la version achetée (à vérifier, voir « Ce qui n’a pas pu être vérifié ») :

- **Sans module de report (solution de base, recommandée pour la V1)** : le client annule avec le lien puis reprend un créneau ; ou il appelle, et Jules déplace le rendez-vous dans Bookly › Calendrier (glisser le rendez-vous). Activer alors la notification « Rendez-vous modifié / reprogrammé » (Rescheduled) pour que le client reçoive la nouvelle heure :

  **Objet :** Votre rendez-vous a été déplacé au {appointment_date} à {appointment_time}

  ```
  Bonjour {client_name},

  Votre rendez-vous « {service_name} » est maintenant prévu le
  {appointment_date} à {appointment_time}.

  Si cet horaire ne vous convient pas : {cancel_appointment_url}
  ou appelez-nous au {company_phone}.

  Optique de la Place
  ```

- **Avec le module d’espace client** (si inclus ou acheté) : il ajoute une page où le client voit et déplace ses rendez-vous. Il exige en général un compte WordPress client : **ne pas l’activer pour la V1** (comptes à protéger, données en plus).

### 6.7 Tâche planifiée (indispensable pour les rappels)

WordPress déclenche ses tâches seulement quand quelqu’un visite le site. Pour que le rappel parte à l’heure :

1. Si Bookly affiche dans ses paramètres une **commande cron** à copier (Bookly › Paramètres › Général ou Notifications), utiliser celle-là.
2. Sinon, cPanel › **Tâches Cron** (Cron Jobs) › Ajouter :
   - Paramètre commun : « Toutes les 5 minutes » (`*/5 * * * *`).
   - Commande : `wget -q -O /dev/null "https://optiquedelaplace.com/wp-cron.php?doing_wp_cron"` (en staging, avant la bascule, cette adresse pointe encore vers l’ancien site : voir la remarque ci-dessous).
   - E-mail cron (en haut de la page) : laisser vide pour ne pas recevoir un mail toutes les 5 minutes.
3. Une fois le cron système en place **et la bascule faite**, ajouter dans `wp-config.php` (cPanel › Gestionnaire de fichiers), au-dessus de la ligne « C’est tout, ne touchez pas à ce qui suit » :
   ```php
   define( 'DISABLE_WP_CRON', true );
   ```

> En staging, le serveur o2switch résout optiquedelaplace.com vers l’ancien site (le DNS n’a pas bougé). Pour les tests, laisser le cron interne de WordPress (ne pas mettre `DISABLE_WP_CRON`) et naviguer sur le site de test pour déclencher les envois ; ou utiliser la commande PHP : `/usr/local/bin/php /home/[À COMPLÉTER : identifiant cPanel]/public_html/wp-cron.php` (chemin à confirmer dans cPanel, colonne de gauche « Répertoire personnel »).

## 7. Préremplissage depuis « Réserver mon essayage »

Sur chaque fiche marque, le bouton « Réserver mon essayage » envoie vers la page de réservation avec le motif et la marque dans l’adresse :

```
https://optiquedelaplace.com/rendez-vous/?motif=lunettes&marque=<identifiant-de-la-marque>
```

| Paramètre | Valeurs | Effet |
| --- | --- | --- |
| `motif` | `controle`, `lunettes`, `lentilles`, `ajustage` | Présélectionne la prestation correspondante |
| `marque` | identifiant (slug) d’une fiche « marque » publiée, par exemple `ray-ban` | Remplit « Marque à essayer » avec le nom de la marque et l’affiche sous le formulaire |

Sans `motif` mais avec `marque`, le motif « Choisir mes lunettes » est présélectionné. Une marque inconnue ou non publiée est ignorée (rien de ce qui est tapé dans l’adresse n’est recopié dans le formulaire).

**Contrat avec le thème** (tâche thème, ne pas modifier ici) : le bouton construit l’adresse ci-dessus avec `add_query_arg( array( 'motif' => 'lunettes', 'marque' => $post->post_name ), get_permalink( <page rendez-vous> ) )`.

### Installation

1. cPanel › **Gestionnaire de fichiers** › `public_html/wp-content/`. Créer le dossier `mu-plugins` s’il n’existe pas.
2. Y téléverser `config/snippets/odlp-reservation.php` (fichier de ce dépôt).
3. Ouvrir le fichier (clic droit › Modifier) et remplacer les quatre `0` du bloc `prestations` par les **ID Bookly** notés en 4.2. Enregistrer.
4. Vérifier : Extensions › onglet **« Indispensables »** (Must-Use) : « ODLP – Préremplissage de la réservation » apparaît.
5. Page « Rendez-vous » (créée par le thème) : remplacer le code court Bookly éventuel par **`[odlp_reservation]`**. Si le gabarit du thème affiche déjà le formulaire lui-même, voir avec la tâche thème pour qu’il appelle `do_shortcode( '[odlp_reservation]' )`.

Ce que fait l’extension : elle transforme `?motif=` en `[bookly-form service_id="…" hide="categories,staff_members"]` et, si une marque est demandée, ajoute un petit script natif qui remplit le champ « Marque à essayer » quand l’étape « Vos coordonnées » s’affiche. Le nom de la marque arrive dans les e-mails via `{custom_fields}`.

> Si le champ personnalisé n’est pas disponible (version gratuite, ou changement de Bookly), le motif reste présélectionné et la marque s’affiche sous le formulaire (« Essayage demandé : … ») ; le client peut la redire au magasin. Rien ne casse.

## 8. Synchronisation avec Google Agenda

But : chaque rendez-vous pris en ligne apparaît dans l’agenda Google de Jules, et (si Bookly le permet en synchro bidirectionnelle) les événements déjà présents dans son agenda, dont **les rendez-vous de janvier pris avec l’ancien module**, bloquent les créneaux correspondants.

> **Limite importante en staging** : Google exige une adresse de retour en **https** pour la connexion (sauf `localhost`). Le site de test est en http tant que le domaine n’a pas basculé (le certificat AutoSSL de cPanel ne peut être émis qu’après la bascule). La synchronisation se **prépare** en staging (projet Google, identifiants) mais ne se **connecte et ne se teste qu’après la bascule**, le jour J (voir `dns-bascule.md`, contrôles).

Tout se fait **avec le compte Google de Jules** (il en reste propriétaire), sur ton ordinateur, Jules à côté.

1. Ouvrir https://console.cloud.google.com/ connecté au compte Google de Jules.
2. Créer un projet : « Site Optique de la Place ».
3. **API et services › Bibliothèque** : chercher « Google Calendar API » › Activer.
4. **API et services › Écran de consentement OAuth** (ou « Google Auth Platform ») :
   - Type d’utilisateur : Externe.
   - Nom de l’application : Optique de la Place – réservations. E-mail d’assistance et contact développeur : l’e-mail de Jules [À COMPLÉTER].
   - Domaine autorisé : `optiquedelaplace.com`.
   - Utilisateurs test : ajouter l’adresse Google de Jules.
   - **Publier l’application** (« En production ») une fois la connexion réussie. En mode « Test », Google coupe l’autorisation au bout de 7 jours et la synchro s’arrête sans prévenir. Une application non vérifiée utilisée par son seul propriétaire fonctionne en production : Google affiche simplement un avertissement à la connexion (« Paramètres avancés › Accéder à… »).
5. **API et services › Identifiants › Créer des identifiants › ID client OAuth** :
   - Type : Application Web.
   - URI de redirection autorisé : **copier exactement celle affichée par Bookly** dans Bookly › Paramètres › Google Agenda (elle ressemble à `https://optiquedelaplace.com/wp-admin/admin.php?page=bookly-staff`, mais prendre celle de Bookly).
   - Créer. Copier **l’ID client** et le **code secret**.
6. Bookly › Paramètres › **Google Agenda** :
   - Coller ID client et code secret. Ces deux valeurs restent dans WordPress : ne jamais les écrire dans ce dépôt ni les envoyer par message.
   - Type de synchronisation : **bidirectionnelle** si proposée (2-way), sinon unidirectionnelle.
   - Modèle du titre de l’événement : `{service_name} – {client_name}` (pas plus : l’agenda Google est chez Google, on y met le minimum ; ne jamais ajouter de note de santé).
   - Limiter la lecture des événements Google à 60 jours (comme la fenêtre de réservation).
7. Bookly › Employés › Jules › onglet **Paramètres avancés** (ou « Google Agenda ») › **Se connecter** › choisir le compte Google de Jules › Autoriser › choisir l’agenda : [À COMPLÉTER] (son agenda principal, ou un agenda « Rendez-vous magasin » s’il préfère les séparer).
8. Contrôle : créer un rendez-vous de test (partie 11, étape 9) et vérifier qu’il apparaît dans Google Agenda sur le téléphone de Jules en moins d’une minute ; créer un événement « Occupé » dans Google Agenda et vérifier que le créneau disparaît du formulaire.

À ajouter dans la politique de confidentialité : Google (agenda) comme destinataire du prénom et du téléphone du client.

## 9. Sécurité et entretien

- Mises à jour automatiques activées pour Bookly et Bookly Pro (partie 2).
- Rôles : seul Jules (et toi) en administrateur. Si un employé doit voir l’agenda, lui donner un compte avec le rôle limité proposé par Bookly, pas administrateur.
- Rétention : une fois par an, supprimer les clients sans rendez-vous depuis [À COMPLÉTER : durée annoncée dans la mention] (Bookly › Clients › filtrer › Supprimer). Mettre un rappel dans l’agenda de Jules.
- Sauvegarde avant chaque mise à jour majeure de Bookly (cPanel › JetBackup, ou export).

## 10. Plan B : LatePoint

À utiliser si Bookly ne convient pas (prix, fonction manquante, souci au test). Mêmes valeurs, mêmes textes.

1. Extensions › Ajouter › **LatePoint** › Installer › Activer. Version gratuite : rendez-vous, e-mails et horaires (doc technique) ; synchro Google Agenda et SMS en Pro (**prix non publié, à vérifier** sur https://latepoint.com).
2. LatePoint › **Paramètres › Général** : fuseau Paris, format 24 h, pas de paiement, délai minimum 2 h, fenêtre 60 jours [À VALIDER].
3. LatePoint › **Agents** : un agent « Jules », e-mail [À COMPLÉTER], horaires mar–sam 9h–12h30 / 14h30–19h (deux plages par jour), lundi et dimanche fermés ; jours de fermeture dans « Jours off ».
4. LatePoint › **Services** : les 4 motifs (30 / 30 / 45 / 15 min), prix masqué, une seule catégorie ou aucune. Noter les ID.
5. LatePoint › **Paramètres › Clients / Champs** : garder **prénom, téléphone, e-mail** ; désactiver nom de famille (ou le rendre facultatif et masqué), notes, et ne créer aucun autre champ. Compte client obligatoire : **non** (réservation en invité) si l’option existe.
6. LatePoint › **Notifications** (Processus / Workflows selon la version) : reprendre les modèles de la partie 6 en remplaçant les codes Bookly par les variables LatePoint affichées à côté de l’éditeur (par exemple `{{customer_first_name}}`, `{{service_name}}`, `{{start_date}}`, `{{start_time}}` : **à vérifier**). Rappel la veille à 18h si la version le permet.
7. Annulation par le client : activer l’option d’annulation depuis l’e-mail ou l’espace client si elle existe sans compte ; sinon, annulation par téléphone indiquée dans les e-mails.
8. Préremplissage : dans `odlp-reservation.php`, mettre `'plugin' => 'latepoint'` et les ID LatePoint. L’extension génère alors `[latepoint_book_form selected_service="ID"]` (**attribut à vérifier** dans la doc LatePoint). Pour la marque, créer un champ personnalisé texte nommé exactement « Marque à essayer (facultatif) » si la version le permet.
9. Synchro Google (Pro) : même projet Google Cloud qu’en partie 8, avec l’URI de redirection affichée par LatePoint.
10. Rejouer le scénario de test de la partie 11.

## 11. Scénario de test complet en staging

À faire sur ton ordinateur (site de test vu grâce au fichier hosts), Un téléphone ne voit pas le site de test (le fichier hosts n’existe que sur l’ordinateur) : pour la vue mobile, utiliser le « mode responsive » du navigateur, puis refaire un vrai test sur téléphone après la bascule. Cocher chaque ligne ; noter tout écart.

Adresse client de test : [À COMPLÉTER] (personnelle, hors @optiquedelaplace.com). Adresse de Jules pour le test : idem ou une seconde adresse personnelle.

| # | Action | Résultat attendu | OK |
| --- | --- | --- | --- |
| 1 | WP Mail SMTP › Outils › Test e-mail vers l’adresse de test | Reçu en boîte de réception (pas en spam) | ☐ |
| 2 | Ouvrir `/rendez-vous/` | Formulaire en noir et blanc, 4 motifs avec leur durée, pas de prix, pas de liste d’employés | ☐ |
| 3 | Choisir « Contrôle de la vue » › un mardi | Premier créneau 9h00, dernier du matin 12h00, reprise à 14h30, dernier 18h30 ; aucun créneau entre 12h30 et 14h30 | ☐ |
| 4 | Choisir « Lentilles » › un samedi | Dernier créneau 18h15 ; dernier du matin 11h45 | ☐ |
| 5 | Choisir un lundi, un dimanche, un jour de fermeture saisi | Aucun créneau, jour grisé | ☐ |
| 6 | Choisir aujourd’hui | Aucun créneau à moins de 2 h | ☐ |
| 7 | Aller au-delà de 60 jours | Jours non réservables | ☐ |
| 8 | Étape coordonnées | Seulement Prénom, Téléphone, E-mail (+ « Marque à essayer » pour les lunettes) ; aucun champ notes, adresse, date de naissance, ni santé ; mention RGPD visible avec lien vers la confidentialité | ☐ |
| 9 | Valider un rendez-vous « Contrôle de la vue » | Étape « C’est noté » avec date et heure ; rendez-vous visible dans Bookly › Calendrier | ☐ |
| 10 | Boîte du client | E-mail de confirmation en français, codes tous remplacés (aucune accolade visible), lien d’annulation présent, expéditeur « Optique de la Place » | ☐ |
| 11 | Boîte de Jules | Notification avec prénom, téléphone, e-mail, motif | ☐ |
| 12 | En-têtes du mail reçu (« Afficher l’original » dans Gmail) | `SPF: PASS`, `DKIM: PASS` (DMARC PASS après la bascule DNS) | ☐ |
| 13 | Refaire le formulaire : le créneau du test 9 | N’est plus proposé | ☐ |
| 14 | Ouvrir une fiche marque, cliquer « Réserver mon essayage » | Arrivée sur `/rendez-vous/?motif=lunettes&marque=…` ; « Choisir mes lunettes » présélectionné ; « Essayage demandé : <Marque>. » affiché | ☐ |
| 15 | Aller jusqu’aux coordonnées | « Marque à essayer » contient le nom de la marque ; modifiable | ☐ |
| 16 | Valider | La marque figure dans la confirmation client et dans la notification de Jules | ☐ |
| 17 | Tester `?motif=lentilles`, `?motif=ajustage`, `?motif=nimporte`, `?marque=marque-inexistante`, `?marque=<script>` | Bon motif présélectionné ; valeurs inconnues ignorées sans erreur ; rien d’étrange affiché | ☐ |
| 18 | Dans le mail de confirmation, cliquer sur « annuler » | Page d’annulation réussie ; e-mails d’annulation reçus par le client et par Jules ; créneau de nouveau libre | ☐ |
| 19 | Prendre un rendez-vous dans 1 h 30, puis cliquer sur annuler | Annulation refusée (délai de 2 h), page avec le téléphone du magasin | ☐ |
| 20 | Dans Bookly › Calendrier, déplacer un rendez-vous de test | Le client reçoit « Votre rendez-vous a été déplacé » avec la nouvelle heure | ☐ |
| 21 | Prendre un rendez-vous pour demain ; attendre 18h (ou régler temporairement le rappel à 1 h avant) et visiter le site | E-mail de rappel reçu à l’heure prévue | ☐ |
| 22 | Prestation « Lentilles » en Privé (si Jules l’a choisi) | Absente du formulaire public ; Jules peut toujours la saisir dans l’admin | ☐ |
| 23 | Vue mobile (mode responsive, 375 px) | Formulaire lisible, zoom possible, boutons assez grands, rien ne déborde | ☐ |
| 24 | Navigation au clavier seul (Tab, Entrée) | Toutes les étapes accessibles, focus visible | ☐ |
| 25 | Après la bascule seulement : synchro Google (partie 8, étape 8) | Rendez-vous de test dans l’agenda de Jules ; événement Google bloque le créneau | ☐ |
| 26 | Après la bascule seulement : rappel par cron système (6.7) | Rappel reçu à l’heure sans visiter le site | ☐ |
| 27 | Nettoyage | Supprimer les rendez-vous et clients de test (Bookly › Rendez-vous, Bookly › Clients) | ☐ |

Si une ligne échoue : corriger le réglage indiqué dans la partie correspondante, puis rejouer la ligne. Si Bookly bloque sur une fonction indispensable (préremplissage, rappels, champ unique « Prénom »), passer au plan B (partie 10) et rejouer tout le scénario.

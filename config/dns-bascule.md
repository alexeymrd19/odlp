# Domaine et DNS : relevé, transfert vers o2switch, bascule et retour arrière

Procédure pas à pas pour faire passer optiquedelaplace.com chez o2switch **sans couper le site ni les mails**, avec un retour arrière possible jusqu’au 31 décembre 2026.

> **Le vrai risque** (doc technique, « Risques et parades ») : si la zone DNS est hébergée chez l’agence, sa fermeture le 31 décembre coupe le site **et** les mails, même si le domaine appartient à Jules. L’objectif de cette procédure est que, **avant le 31 décembre**, les serveurs DNS du domaine soient ceux d’o2switch.
>
> - Valeurs propres au client : **[À COMPLÉTER]**.
> - Le code de transfert (EPP) est un secret : il se saisit directement chez o2switch, jamais dans ce dépôt ni par message.
> - Le domaine se transfère **au nom et à l’e-mail de Jules**, jamais au tien.

## Ce qui n’a pas pu être vérifié

- **Relevé de la zone actuelle : non fait.** Le script `scripts/releve-dns.sh` a été lancé le 18 décembre 2026 depuis l’environnement de rédaction, mais cet environnement n’a pas d’accès DNS réel (le résolveur local répond « domaine inexistant » à toute question et les résolveurs publics sont bloqués). Aucun relevé n’est donc joint : **le lancer depuis ton ordinateur** (étape 1) avant toute modification.
- **Pages o2switch non consultées** (faq.o2switch.fr injoignable) : nom des serveurs DNS o2switch, prix et délai du transfert d’un .com, menus exacts de l’espace client. Les valeurs « habituelles » citées ci-dessous sont à confirmer dans cPanel ou l’espace client.

## Calendrier cible

| Quand | Étape | Section |
| --- | --- | --- |
| Dès maintenant | Relevé complet de la zone, registrar, DNSSEC | 1 |
| Dès maintenant | Demande à l’agence : déverrouillage, code EPP, baisse des TTL | 2 |
| Dès réception du code (au plus tard lundi 21 déc.) | Lancer le transfert chez o2switch | 4 |
| Au plus tard **23 déc.** | Préparer la zone chez o2switch (copie de l’ancienne + A vers o2switch) | 3 |
| La veille de la bascule | TTL à 300 s, sauvegarde du site, nouvelle boîte testée | 5 |
| Jour J (23 déc. visé, **26 déc. au plus tard**) | Basculer le site (A), garder les anciens MX | 6.1 |
| Dès les mails copiés (1re passe imapsync faite) | Basculer les MX vers o2switch | 6.2 |
| Jour J + 1 | Contrôles, 2e passe imapsync, téléphone de Jules | 7 |
| Jusqu’au **30 déc.** | Retour arrière possible | 8 |
| Après le 31 déc. | Nettoyage : SPF, TTL, ancien compte mail | 9 |

Pourquoi « 26 décembre au plus tard » : un changement de serveurs DNS (NS) se propage en **jusqu’à 48 heures** (durée fixée par le registre .com, qu’on ne peut pas raccourcir). Il faut que la propagation soit finie bien avant la coupure de l’agence.

## 1. Relever la zone actuelle

À faire **avant toute modification**, et à refaire juste avant la bascule (la zone a pu changer).

### 1.1 Lancer le script

Sur ton ordinateur (Linux, macOS, ou WSL sous Windows) :

```bash
# depuis la racine du dépôt
bash config/scripts/releve-dns.sh                          # résolveur 1.1.1.1 par défaut
bash config/scripts/releve-dns.sh optiquedelaplace.com 9.9.9.9   # second résolveur, pour comparer
```

Le script produit `releve-optiquedelaplace.com-<date>.txt` (lisible) et `.csv` (nom;type;ttl;valeur). Il relève :

- les serveurs DNS faisant autorité (NS) et le SOA ;
- le registrar et la date d’expiration (si la commande `whois` est installée ; sinon https://lookup.icann.org) ;
- A, AAAA, CNAME, MX, TXT (dont SPF et vérifications Google), SRV, CAA, pour la racine et les sous-domaines courants (www, mail, webmail, smtp, imap, ftp, autodiscover, rdv, booking, shop, blog…) ;
- DMARC (`_dmarc`) et DKIM pour les sélecteurs courants ;
- la présence de DNSSEC (enregistrement DS).

Il interroge directement le premier serveur NS de la zone, pour obtenir les vrais TTL.

### 1.2 Compléter à la main

Un serveur DNS ne donne pas la liste de tous ses noms : le script teste les noms habituels. Compléter avec :

1. **La zone complète demandée à l’agence** (mail de Jules, doc technique) : comparer ligne à ligne avec le relevé et ajouter les noms manquants à la liste `SOUS_DOMAINES` du script, puis le relancer.
2. **Le sélecteur DKIM réel** : ouvrir un e-mail envoyé récemment depuis l’ancienne boîte, « Afficher l’original », ligne `DKIM-Signature:` › valeur après `s=`. Interroger : `dig +short TXT <sélecteur>._domainkey.optiquedelaplace.com`.
3. **Les vérifications Google** (Search Console, Google Workspace…) : lignes TXT `google-site-verification=…` : à recopier telles quelles dans la nouvelle zone, sinon la propriété Search Console est perdue.

### 1.3 Ranger le relevé

- Joindre le relevé au dossier de bascule (ce dépôt : `config/releves/`, à créer ; un relevé DNS est public, il ne contient aucun secret).
- **Recopier dans le tableau ci-dessous** les valeurs qui serviront au retour arrière :

| Enregistrement | Valeur actuelle (relevé) | TTL actuel |
| --- | --- | --- |
| NS | [À COMPLÉTER] | |
| A `optiquedelaplace.com` | [À COMPLÉTER] | |
| A ou CNAME `www` | [À COMPLÉTER] | |
| MX (priorité + serveur) | [À COMPLÉTER] | |
| TXT SPF | [À COMPLÉTER] | |
| TXT `_dmarc` | [À COMPLÉTER] | |
| DKIM (sélecteur + valeur) | [À COMPLÉTER] | |
| Autres (vérifications Google, sous-domaines) | [À COMPLÉTER] | |
| Registrar actuel | [À COMPLÉTER] | |
| Titulaire déclaré | [À COMPLÉTER] (doit être Jules ou sa société) | |
| Date d’expiration | [À COMPLÉTER] | |
| DNSSEC (DS présent ?) | [À COMPLÉTER] | |

## 2. Demandes à l’agence

Par écrit (le mail de Jules du doc technique couvre la plupart des points). Vérifier que la réponse contient :

1. **Déverrouillage** du domaine (statut `clientTransferProhibited` retiré ; visible dans le whois après coup).
2. **Code de transfert** (EPP / auth code), transmis à Jules seul.
3. **Zone DNS complète** (fichier ou capture), pour compléter le relevé.
4. **Baisse des TTL à 300 secondes** sur les enregistrements A, CNAME `www` et MX de la zone actuelle, **au moins 24 h avant** la bascule (le TTL actuel, souvent 3600 ou 86400 s, est le temps pendant lequel les anciens réglages restent en cache). Si l’agence refuse ou ne répond pas : la bascule fonctionne quand même, elle prend seulement plus de temps à se propager (jusqu’à l’ancien TTL).
5. **Désactivation de DNSSEC** si le relevé montre un enregistrement DS : un changement de serveurs DNS avec DNSSEC actif rend le domaine injoignable pour une partie des internautes.
6. **Maintien du site, de la zone et des mails** jusqu’à la fin du transfert, et devis de prolongation jusqu’au 31 janvier 2027.
7. Confirmation que l’adresse e-mail du titulaire (whois) est valide et lue par Jules : le registrar y envoie souvent une demande d’accord pour le transfert.

## 3. Préparer la zone chez o2switch

Le domaine étant le domaine principal du compte o2switch (choisi à la commande : « j’ai déjà un nom de domaine »), cPanel a déjà créé une zone pour lui. Elle n’est **pas encore utilisée** : rien de ce qui suit n’a d’effet tant que les serveurs DNS du domaine ne sont pas ceux d’o2switch.

cPanel › **Éditeur de zone** (Zone Editor) › optiquedelaplace.com › **Gérer**.

1. Noter les enregistrements créés par o2switch (A de la racine et de `www` vers l’adresse IP du serveur, MX vers o2switch, `mail`, `webmail`, `cpanel`, `autodiscover`, SPF, DKIM…). Noter l’**adresse IP du serveur o2switch** : [À COMPLÉTER] (colonne de droite de cPanel, « Adresse IP partagée »).
2. **Remettre provisoirement les anciens MX** : modifier les MX pour qu’ils soient **identiques à ceux du relevé** (même priorité, même serveur), TTL 300. Ainsi, au moment où la zone o2switch entrera en service, les mails continueront d’arriver dans l’ancienne boîte tant que la copie n’est pas faite (« A puis MX »).
   - Si l’ancien MX est un nom **dans le domaine** (par exemple `mail.optiquedelaplace.com`), ce nom pointe désormais vers o2switch dans la nouvelle zone : créer un nom dédié `ancien-mx.optiquedelaplace.com` de type A vers l’**adresse IP relevée** de l’ancien serveur mail, et faire pointer le MX provisoire vers `ancien-mx.optiquedelaplace.com`.
3. Recopier depuis le relevé tout ce qui doit survivre : TXT de vérification Google, autres sous-domaines utiles [À COMPLÉTER], **ancien DKIM** (pour que les mails encore envoyés depuis l’ancienne boîte restent signés valablement), CAA éventuels (sinon les supprimer, ils peuvent bloquer le certificat AutoSSL).
4. **SPF** : un seul enregistrement TXT `v=spf1`, qui autorise **les deux** serveurs pendant la transition (voir `emails-smtp.md`, 5.3).
5. **DMARC** : reprendre l’ancien, ou créer celui de `emails-smtp.md`, 5.3.
6. Laisser A de la racine et `www` sur l’adresse IP o2switch (le site). TTL de chaque enregistrement modifié : **300**.
7. Contrôler la zone o2switch **avant** qu’elle serve, en interrogeant directement un serveur DNS o2switch :
   ```bash
   dig +short @[À COMPLÉTER : serveur DNS o2switch, par exemple ns1.o2switch.net] optiquedelaplace.com A
   dig +short @[À COMPLÉTER : même serveur] optiquedelaplace.com MX
   dig +short @[À COMPLÉTER : même serveur] optiquedelaplace.com TXT
   ```
   Attendu : A = IP o2switch, MX = **anciens** MX, un seul SPF.

Les noms des serveurs DNS o2switch sont indiqués dans l’espace client o2switch ou par le support (habituellement `ns1.o2switch.net` et `ns2.o2switch.net` : **à confirmer**) : [À COMPLÉTER].

## 4. Transfert du domaine vers o2switch (code EPP)

Le transfert change de **registrar** (qui facture le domaine). Il ne change pas, à lui seul, les serveurs DNS : c’est l’étape 6.1 qui fait servir la zone o2switch.

Conditions habituelles d’un transfert de .com : domaine déverrouillé, enregistré ou transféré depuis plus de 60 jours, non expiré, code EPP valide. Un transfert de .com **ajoute en général un an** au domaine (payant) ; délai : jusqu’à 5 jours, souvent moins si l’ancien registrar valide.

1. Espace client o2switch (avec Jules, sur ton ordinateur, compte de Jules) › **Domaines** › **Transférer un domaine** (libellé à confirmer).
2. Saisir `optiquedelaplace.com`, puis le **code EPP** (Jules le colle depuis le mail de l’agence).
3. Titulaire : **Jules** ou sa société, avec son adresse e-mail personnelle [À COMPLÉTER] (pas l’adresse @optiquedelaplace.com, qui dépend du domaine lui-même).
4. **Serveurs DNS demandés pendant le transfert** : si le formulaire propose de garder les DNS actuels ou d’utiliser ceux d’o2switch, choisir ceux d’**o2switch seulement si la zone o2switch est prête** (étape 3 faite et contrôlée) et si on est prêt à basculer le site (étape 6.1). Sinon, garder les DNS actuels et faire 6.1 plus tard.
5. Payer (carte de Jules). Prix du transfert : [À COMPLÉTER] (non vérifié).
6. Surveiller la boîte personnelle de Jules : le registrar actuel ou o2switch peut demander une confirmation par e-mail. La valider rapidement.
7. Suivre l’état dans l’espace client o2switch. Quand le transfert est terminé, vérifier :
   ```bash
   whois optiquedelaplace.com | grep -iE 'registrar:|name server|status|expir'
   ```
   Registrar = celui d’o2switch ; expiration prolongée d’un an.

**Si le transfert n’est pas terminé le 26 décembre** : ne pas attendre. Demander à l’agence (registrar actuel) de **remplacer les serveurs DNS** du domaine par ceux d’o2switch (étape 6.1, variante B). Le transfert peut se finir plus tard sans rien couper. En dernier recours : prolongation du site et des mails jusqu’au 31 janvier (devis).

## 5. La veille de la bascule

| # | Action | OK |
| --- | --- | --- |
| 1 | Relancer `releve-dns.sh` et comparer avec le premier relevé (rien n’a changé ? TTL bien à 300 chez l’agence ?) | ☐ |
| 2 | Sauvegarde complète du site de test : cPanel › JetBackup (ou Sauvegarde) › fichiers + base de données ; télécharger une copie | ☐ |
| 3 | Nouvelle boîte o2switch testée (webmail, envoi) ; 1re passe imapsync faite si possible (`emails-smtp.md`) | ☐ |
| 4 | Zone o2switch prête et contrôlée (étape 3, point 7) | ☐ |
| 5 | Redirections prêtes (`redirections/`, tâche séparée) | ☐ |
| 6 | DNSSEC désactivé chez l’agence s’il était actif | ☐ |
| 7 | Prévenir Jules de l’heure de bascule ; choisir un moment calme (matin, magasin fermé ou peu de monde) | ☐ |

## 6. Ordre exact des changements

### 6.1 Basculer le site (A) — les mails ne bougent pas

**Variante A — par les serveurs DNS (cas normal)** : faire servir la zone o2switch préparée en 3 (A = o2switch, MX = anciens).

1. Là où le domaine est géré à ce moment-là (espace client o2switch si le transfert est fini ; sinon chez l’agence ou son registrar) : **remplacer les serveurs DNS** par ceux d’o2switch [À COMPLÉTER].
2. Propagation : de quelques minutes à 48 heures. Pendant ce temps, certains visiteurs voient l’ancien site, d’autres le nouveau ; les mails arrivent dans tous les cas dans l’**ancienne** boîte (les deux zones ont les mêmes MX). Aucun mail n’est perdu.

**Variante B — l’agence modifie sa propre zone** (si elle accepte et si le changement de DNS doit attendre) : lui demander de remplacer **uniquement** les A de la racine et de `www` par l’IP o2switch. Ne pas toucher aux MX. Il faudra quand même faire la variante A avant le 26 décembre, puisque la zone de l’agence disparaît le 31.

Juste après, sur le site (dès que ton ordinateur voit le nouveau site **sans** fichier hosts — retirer la ligne du fichier hosts) :

3. cPanel › **SSL/TLS Status** › « Run AutoSSL » pour `optiquedelaplace.com` et `www` : le certificat est émis une fois que le domaine pointe vers o2switch (quelques minutes à quelques heures).
4. Réglages › Général : adresses WordPress et du site en **https://optiquedelaplace.com** (le thème a pu les régler en http ; changer seulement quand le certificat est valide, sinon l’admin devient inaccessible).
5. Forcer le https : cPanel › Domaines › « Forcer la redirection HTTPS » (si proposé), ou règle dans `.htaccess` fournie avec les redirections.
6. Coller les redirections dans `.htaccess` (tâche `redirections/`).
7. Réglages › Lecture : **décocher** « Demander aux moteurs de recherche de ne pas indexer ce site ».
8. Contrôles de la section 7.1.

### 6.2 Basculer les mails (MX) — une fois les mails copiés

Seulement quand : la 1re passe imapsync est faite et vérifiée (`emails-smtp.md`, partie 2) **et** la zone o2switch est en service (6.1 propagé : `dig +short NS optiquedelaplace.com` renvoie les serveurs o2switch depuis deux résolveurs différents).

1. cPanel › Éditeur de zone › optiquedelaplace.com › Gérer : remplacer le(s) MX provisoire(s) par le MX **o2switch** noté à l’étape 3, point 1 (généralement `optiquedelaplace.com` ou `mail.optiquedelaplace.com`, priorité 0 ou 10), TTL 300. Supprimer le nom `ancien-mx` s’il a été créé.
2. cPanel › **Routage des e-mails** : vérifier « Échangeur de messagerie local » (`emails-smtp.md`, partie 1).
3. cPanel › **Délivrabilité des e-mails** : installer DKIM et SPF suggérés (le SPF garde encore l’ancien serveur jusqu’au 31 décembre), DMARC selon `emails-smtp.md`, 5.3.
4. Envoyer un mail depuis une adresse personnelle vers l’adresse du magasin : il doit arriver dans le **webmail o2switch** (dans l’heure, selon les caches).
5. 24 h plus tard : 2e passe imapsync, puis reconfiguration du téléphone de Jules (`emails-smtp.md`, parties 2.6 et 6). Retirer le transfert du plan B s’il avait été mis en place.

## 7. Contrôles

### 7.1 Après la bascule du site

| # | Contrôle | Commande ou action | Attendu | OK |
| --- | --- | --- | --- | --- |
| 1 | Serveurs DNS | `dig +short NS optiquedelaplace.com @1.1.1.1` puis `@9.9.9.9` | Serveurs o2switch (après propagation) | ☐ |
| 2 | Adresse du site | `dig +short A optiquedelaplace.com @1.1.1.1` et `www` | IP o2switch | ☐ |
| 3 | Mails inchangés | `dig +short MX optiquedelaplace.com @1.1.1.1` | **Anciens** MX (jusqu’à 6.2) | ☐ |
| 4 | Certificat | Ouvrir https://optiquedelaplace.com et https://www.optiquedelaplace.com | Cadenas, pas d’alerte | ☐ |
| 5 | http → https, www → sans www (ou l’inverse, selon le réglage choisi) | `curl -sI http://optiquedelaplace.com` et `curl -sI https://www.optiquedelaplace.com` | Redirection 301 vers l’adresse canonique | ☐ |
| 6 | Pages clés | Accueil, Marques, une marque, Lentilles, Magasin, Rendez-vous, Mentions légales, Confidentialité | S’affichent, sur ordinateur et sur un vrai téléphone | ☐ |
| 7 | Anciennes adresses | 5 URL du fichier de redirections, avec `curl -sI` | 301 / 302 / 410 comme prévu | ☐ |
| 8 | Formulaire de contact | Envoyer un message (`formulaire-contact.md`, test) | Reçu par le magasin, en boîte de réception | ☐ |
| 9 | Réservation de bout en bout | Prendre puis annuler un rendez-vous (`reservation.md`, partie 11) | Mails client et Jules reçus | ☐ |
| 10 | Synchro Google Agenda | La connecter maintenant (`reservation.md`, partie 8) | Rendez-vous de test dans l’agenda de Jules | ☐ |
| 11 | Indexation | Réglages › Lecture ; `curl -s https://optiquedelaplace.com/robots.txt` | Indexation autorisée, pas de `Disallow: /` | ☐ |
| 12 | Search Console | Vérifier la propriété (le TXT Google a été recopié), envoyer `https://optiquedelaplace.com/wp-sitemap.xml` | Propriété validée, plan du site accepté | ☐ |
| 13 | Fiche Google | Lien de rendez-vous de la fiche Google Business Profile | Pointe vers `/rendez-vous/` | ☐ |

Outil en ligne utile pour voir la propagation depuis plusieurs pays : https://dnschecker.org (taper le domaine, type A, NS ou MX).

### 7.2 Après la bascule des MX

| # | Contrôle | Attendu | OK |
| --- | --- | --- | --- |
| 1 | `dig +short MX optiquedelaplace.com @1.1.1.1` | MX o2switch | ☐ |
| 2 | Mail entrant depuis Gmail et depuis Outlook/Hotmail | Arrive dans la boîte o2switch | ☐ |
| 3 | Mail sortant depuis le téléphone de Jules vers Gmail | Reçu, en-têtes SPF / DKIM / DMARC = PASS | ☐ |
| 4 | Délivrabilité des e-mails (cPanel) | DKIM et SPF au vert | ☐ |
| 5 | 2e passe imapsync (J+1) | 0 erreur | ☐ |
| 6 | Rendez-vous de test | Notification reçue par Jules dans la nouvelle boîte | ☐ |

## 8. Retour arrière (possible jusqu’au 30 décembre)

Le retour arrière n’a de sens que **tant que l’agence fait tourner l’ancien site et l’ancienne messagerie**, donc avant le 31 décembre. Grâce au TTL de 300 s, un changement d’enregistrement A ou MX dans la zone o2switch se propage en quelques minutes.

| Problème | Retour arrière | Délai |
| --- | --- | --- |
| Le nouveau site est cassé (et pas réparable dans l’heure) | Zone o2switch : remettre l’A de la racine et de `www` sur les **anciennes valeurs** du tableau 1.3 | ~5 min (TTL 300) |
| Les mails n’arrivent pas chez o2switch | Zone o2switch : remettre le(s) MX provisoire(s) vers l’ancien serveur (tableau 1.3, ou `ancien-mx`) | ~5 min |
| La zone o2switch elle-même pose problème (DNS) | Remettre les **anciens serveurs NS** chez le registrar (tableau 1.3) | Jusqu’à 48 h : à éviter, d’où la vérification de l’étape 3, point 7, avant |
| Le transfert du domaine échoue ou est refusé | Rien à défaire : le domaine reste chez l’ancien registrar ; demander de nouveau le code, ou changer seulement les NS (4, dernier paragraphe) | — |

Après un retour arrière : noter la cause, corriger sur le site de test (fichier hosts de nouveau), puis refaire 6.1 ou 6.2. Si un retour arrière est encore nécessaire le **29 décembre**, demander immédiatement la prolongation d’un mois à l’agence.

**À partir du 31 décembre**, l’ancien site et l’ancienne messagerie n’existent plus : il n’y a plus de retour arrière possible, seulement des corrections chez o2switch. D’où l’importance des contrôles de la section 7 dans les jours qui précèdent.

## 9. Après le 31 décembre (nettoyage)

1. **SPF** : retirer l’ancien serveur d’envoi ; garder la seule valeur proposée par cPanel.
2. **Ancien DKIM** recopié à l’étape 3, point 3 : le supprimer.
3. **TTL** : remonter à 3600 s (ou 14400) les enregistrements passés à 300.
4. **DMARC** : passer à `p=quarantine` après 2 à 4 semaines de rapports sans échec.
5. Relancer `releve-dns.sh` et ranger ce relevé « après » à côté du relevé « avant ».
6. Vérifier dans l’espace client o2switch : domaine au nom de Jules, **renouvellement automatique activé**, carte de Jules à jour, date d’expiration notée dans son agenda.
7. Supprimer l’ancien compte mail du téléphone de Jules (`emails-smtp.md`, partie 6).

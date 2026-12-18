# E-mails : boîte o2switch, copie des anciens mails, envoi du site (SMTP), SPF/DKIM/DMARC

Procédure pas à pas. Objectif : **même adresse avant et après**, aucun ancien mail perdu, et des e-mails du site (rendez-vous, formulaire) qui arrivent en boîte de réception.

> - Toute valeur propre au magasin est marquée **[À COMPLÉTER]**.
> - **Aucun mot de passe dans ce dépôt, ni par SMS, ni par messagerie.** Les mots de passe se saisissent sur ton ordinateur, Jules à côté, et se rangent dans son gestionnaire de mots de passe.
> - Ordre général (doc technique, « Mails ») : créer la boîte › copier les anciens mails › basculer les MX › recopier le reliquat › reconfigurer le téléphone.

## Ce qui n’a pas pu être vérifié

Les pages officielles (faq.o2switch.fr, wordpress.org, imapsync.lamiral.info) n’étaient pas joignables depuis l’environnement de rédaction (18 décembre 2026). À contrôler :

| Point | Ce qu’on suppose | Où vérifier |
| --- | --- | --- |
| Serveurs et ports o2switch | IMAP 993 (SSL/TLS), SMTP 465 (SSL/TLS), nom du serveur propre au compte | cPanel › Comptes de messagerie › **Connect Devices** (« Configurer le client de messagerie ») : c’est la seule source fiable |
| Outil « Délivrabilité des e-mails » | Présent dans le cPanel o2switch, installe DKIM et SPF quand la zone DNS est chez o2switch | cPanel › section E-mail |
| Accès SSH chez o2switch | Non confirmé (doc technique) | cPanel › Terminal, ou support o2switch |
| WP Mail SMTP | Le mode « Autre SMTP » est dans la version gratuite | https://wordpress.org/plugins/wp-mail-smtp/ |
| imapsync | Gratuit (source), binaires et image Docker officielle | https://imapsync.lamiral.info |

## 0. Ce qu’il faut avoir sous la main

| Information | Valeur |
| --- | --- |
| Adresse(s) actuelle(s) exacte(s) | [À COMPLÉTER] (ex. contact@optiquedelaplace.com, et alias éventuels) |
| Ancien serveur IMAP, port, chiffrement | [À COMPLÉTER] (agence, ou réglages du téléphone de Jules) |
| Ancien identifiant (souvent l’adresse complète) | [À COMPLÉTER] |
| Ancien mot de passe | Connu de Jules, saisi par lui, jamais écrit ici |
| Taille approximative de la boîte | [À COMPLÉTER] (visible dans le webmail actuel) |
| Comptes liés à l’adresse (Google, réseaux sociaux, fournisseurs, banque) | [À COMPLÉTER] |

**Retrouver l’ancien serveur IMAP depuis le téléphone de Jules** (si l’agence tarde) :

- iPhone : Réglages › Apps › Mail › Comptes (ou Réglages › Mail › Comptes) › le compte › le compte e-mail › « Serveur de réception » : nom d’hôte. Le mot de passe n’est pas lisible : Jules doit le connaître.
- Android (Gmail) : Gmail › Paramètres › le compte › Paramètres du serveur entrant.
- Ne rien modifier sur le téléphone à ce stade.

## 1. Créer la boîte o2switch (même adresse)

1. cPanel › **Comptes de messagerie** (Email Accounts) › **Créer**.
2. Domaine : `optiquedelaplace.com`. Nom d’utilisateur : la partie avant le @ de l’adresse actuelle : [À COMPLÉTER].
3. Mot de passe : **Générer**, puis Jules l’enregistre tout de suite dans son gestionnaire. Ne pas le noter ailleurs.
4. Espace de stockage : **Illimité** (ou au moins 3 fois la taille actuelle de l’ancienne boîte).
5. Décocher « Envoyer un e-mail de bienvenue… » si proposé. Créer.
6. Recommencer pour chaque autre boîte existante [À COMPLÉTER]. Pour un simple alias (adresse qui renvoie vers une autre), utiliser cPanel › **Redirecteurs** (Forwarders) au lieu d’une boîte.
7. **Boîte d’envoi du site (recommandé)** : créer aussi `site@optiquedelaplace.com` [À VALIDER], mot de passe généré. Le site enverra ses e-mails avec elle : si Jules change un jour le mot de passe de sa boîte, les confirmations de rendez-vous continuent de partir. Les réponses des clients iront quand même à l’adresse du magasin (« Répondre à »).
8. Noter les réglages : Comptes de messagerie › ligne de la boîte › **Connect Devices** :

| Réglage | Valeur relevée dans cPanel |
| --- | --- |
| Serveur entrant (IMAP) | [À COMPLÉTER] |
| Port IMAP | [À COMPLÉTER] (en général 993, SSL/TLS) |
| Serveur sortant (SMTP) | [À COMPLÉTER] |
| Port SMTP | [À COMPLÉTER] (en général 465, SSL/TLS) |
| Identifiant | L’adresse complète |

   Prendre le **nom du serveur o2switch** (et non `mail.optiquedelaplace.com`) : tant que le domaine n’a pas basculé, `mail.optiquedelaplace.com` pointe encore chez l’agence.

### Routage des e-mails (important avant la bascule)

cPanel › **Routage des e-mails** (Email Routing) › domaine optiquedelaplace.com :

- **Avant la bascule des MX** : laisser « Détecter automatiquement » ; cPanel doit afficher « Échangeur de messagerie distant » (Remote) puisque les MX pointent encore chez l’agence. Ainsi, un e-mail envoyé par le site à contact@ part vraiment vers l’ancienne boîte, au lieu de rester bloqué dans la nouvelle.
- **Après la bascule des MX** (`dns-bascule.md`, étape MX) : vérifier que cPanel affiche « Échangeur de messagerie local » (Local). Sinon, le choisir à la main.

### Tester la nouvelle boîte

1. cPanel › Comptes de messagerie › **Vérifier les e-mails** (Webmail, Roundcube).
2. Envoyer un e-mail depuis le webmail vers une adresse personnelle : il doit arriver (éventuellement en spam tant que DKIM n’est pas publié : normal à ce stade).
3. La réception depuis l’extérieur ne marchera qu’**après** la bascule des MX.

## 2. Copier les anciens mails avec imapsync (méthode recommandée)

imapsync copie dossier par dossier, conserve les dates, les dossiers et l’état lu / non lu, et peut être relancé sans créer de doublons. On le lance **une première fois dès que l’accès à l’ancienne boîte est connu**, puis **une seconde fois juste après la bascule des MX** pour récupérer les mails arrivés entre-temps.

### 2.1 Où le lancer

Au choix, sur ton ordinateur :

- **Linux ou macOS** : installer imapsync (paquet `imapsync` sur Debian/Ubuntu récents, Homebrew sur macOS) ou utiliser Docker.
- **Windows** : WSL (Ubuntu) puis comme Linux, ou l’exécutable Windows officiel.
- **Docker** (le plus simple partout) : image officielle `gilleslamiral/imapsync`.
- Chez o2switch, seulement si le Terminal (SSH) est disponible dans cPanel (non confirmé).

### 2.2 Préparer les mots de passe sans les écrire en clair dans l’historique

Dans un dossier de travail **hors du dépôt Git** (par exemple `~/odlp-imap/`) :

```bash
mkdir -p ~/odlp-imap && cd ~/odlp-imap
umask 077
read -rs -p "Mot de passe ANCIENNE boîte : " P1; printf '%s' "$P1" > pass1.txt; unset P1; echo
read -rs -p "Mot de passe NOUVELLE boîte o2switch : " P2; printf '%s' "$P2" > pass2.txt; unset P2; echo
```

Jules tape lui-même les mots de passe. Les deux fichiers sont supprimés à la fin (2.6).

### 2.3 Essai à blanc (ne copie rien)

```bash
imapsync \
  --host1 "[À COMPLÉTER : ancien serveur IMAP]" --port1 993 --ssl1 \
  --user1 "[À COMPLÉTER : adresse]" --passfile1 pass1.txt \
  --host2 "[À COMPLÉTER : serveur IMAP o2switch]" --port2 993 --ssl2 \
  --user2 "[À COMPLÉTER : adresse]" --passfile2 pass2.txt \
  --automap \
  --justfolders --dry
```

Avec Docker, remplacer `imapsync` par :

```bash
docker run --rm -v "$PWD":/data -w /data gilleslamiral/imapsync imapsync
```

(les fichiers `pass1.txt` et `pass2.txt` sont alors lus dans `/data`).

À lire dans la sortie :

- les deux connexions réussissent (« Host1 … success login », « Host2 … success login ») ;
- la liste des dossiers de l’ancienne boîte et leur correspondance dans la nouvelle. `--automap` associe Envoyés / Sent, Corbeille / Trash, Brouillons / Drafts, Indésirables / Junk. Si un dossier spécial est mal associé, ajouter par exemple `--f1f2 "INBOX.Sent Messages=Sent"`.

Si l’ancien serveur utilise le port 143 avec STARTTLS : remplacer `--port1 993 --ssl1` par `--port1 143 --tls1`.

### 2.4 Copie réelle

Même commande **sans** `--justfolders --dry`, avec un journal :

```bash
imapsync \
  --host1 "[À COMPLÉTER]" --port1 993 --ssl1 \
  --user1 "[À COMPLÉTER]" --passfile1 pass1.txt \
  --host2 "[À COMPLÉTER]" --port2 993 --ssl2 \
  --user2 "[À COMPLÉTER]" --passfile2 pass2.txt \
  --automap \
  --logdir . --logfile imapsync-1re-passe.txt
```

- Durée : de quelques minutes à quelques heures selon la taille. Si la connexion coupe, relancer la même commande : imapsync reprend sans doublon.
- Ne **rien supprimer** de l’ancienne boîte (pas d’option `--delete1`).
- Répéter pour chaque boîte.

### 2.5 Vérifier

1. Fin du journal : « Detected 0 errors » ; noter les totaux « Messages transferred » et « Total size » de chaque côté.
2. Comparer le nombre de messages **dossier par dossier** :

   ```bash
   imapsync [mêmes options de connexion que ci-dessus] --justfoldersizes
   ```

   Reporter dans le tableau :

   | Dossier | Ancienne boîte | Nouvelle boîte | Écart expliqué |
   | --- | --- | --- | --- |
   | Boîte de réception | [À COMPLÉTER] | [À COMPLÉTER] | |
   | Envoyés | | | |
   | Autres dossiers | | | |

   Un petit écart peut venir de doublons dans l’ancienne boîte (imapsync les signale). Tout écart important : relancer, puis lire les erreurs du journal.
3. Ouvrir le webmail o2switch : retrouver un mail ancien (le plus vieux), un mail récent, une pièce jointe.

### 2.6 Seconde passe après la bascule des MX

Le jour de la bascule des MX (`dns-bascule.md`), **attendre 24 h** que tous les serveurs aient pris en compte les nouveaux MX, puis relancer la commande de 2.4 avec `--logfile imapsync-2e-passe.txt`. Seuls les mails arrivés dans l’ancienne boîte entre-temps sont copiés. À faire **avant le 31 décembre**.

Ensuite :

```bash
shred -u pass1.txt pass2.txt 2>/dev/null || rm -P pass1.txt pass2.txt 2>/dev/null || rm -f pass1.txt pass2.txt
```

Garder les journaux (ils ne contiennent pas les mots de passe) avec le relevé DNS.

## 3. Option non technique : copier avec Thunderbird

Pour Jules seul, ou si imapsync n’est pas utilisable. Plus lent, et il faut vérifier les compteurs soi-même.

1. Installer Thunderbird (https://www.thunderbird.net) sur un ordinateur.
2. **Ajouter l’ancienne boîte** : Paramètres des comptes › Gestion des comptes › Ajouter un compte de messagerie › prénom, adresse, ancien mot de passe › **Configuration manuelle** › Entrant IMAP, serveur et port de l’ancienne boîte [À COMPLÉTER], SSL/TLS, identifiant = adresse complète › Terminé.
3. Attendre que tous les dossiers se chargent (clic droit sur chaque dossier › Propriétés › « Réparer le dossier » si un compteur paraît faux).
4. **Ajouter la nouvelle boîte o2switch** de la même façon, avec les serveurs relevés en partie 1. Thunderbird refuse deux comptes avec la même adresse ? Donner au second un nom différent (« contact – o2switch ») : seul le nom affiché change.
5. Pour chaque dossier de l’ancienne boîte : le sélectionner › Ctrl+A (Cmd+A sur Mac) › clic droit › **Copier vers** › nouvelle boîte › dossier équivalent (créer les dossiers manquants avant : clic droit sur le compte › Nouveau dossier).
   Utiliser **Copier**, jamais **Déplacer**.
6. Attendre la fin (barre d’état en bas). Comparer le nombre de messages de chaque dossier (clic droit › Propriétés › Informations), et remplir le même tableau qu’en 2.5.
7. Refaire l’étape 5 pour les mails arrivés entre-temps, **après** la bascule des MX.
8. Bonus : Thunderbird garde aussi une copie locale sur l’ordinateur, qui sert d’archive supplémentaire.

## 4. Envoi des e-mails du site : WP Mail SMTP

Sans ce réglage, WordPress envoie avec la fonction mail du serveur, sans authentification : les confirmations de rendez-vous finissent souvent en spam.

1. Extensions › Ajouter › **WP Mail SMTP** (éditeur WPForms) › Installer › Activer. Version gratuite suffisante. Fermer l’assistant de configuration s’il s’ouvre (« Retour au tableau de bord »).
2. **Mettre les réglages dans `wp-config.php`** plutôt que dans l’admin : le mot de passe n’est alors ni dans la base de données ni visible à l’écran. cPanel › Gestionnaire de fichiers › `public_html/wp-config.php` › Modifier. Ajouter **au-dessus** de la ligne « C’est tout, ne touchez pas à ce qui suit » :

   ```php
   // WP Mail SMTP : envoi par la boîte o2switch (voir config/emails-smtp.md).
   define( 'WPMS_ON', true );
   define( 'WPMS_MAILER', 'smtp' );
   define( 'WPMS_SMTP_HOST', '[À COMPLÉTER : serveur SMTP o2switch]' );
   define( 'WPMS_SMTP_PORT', 465 );
   define( 'WPMS_SSL', 'ssl' );
   define( 'WPMS_SMTP_AUTH', true );
   define( 'WPMS_SMTP_AUTOTLS', true );
   define( 'WPMS_SMTP_USER', '[À COMPLÉTER : site@optiquedelaplace.com]' );
   define( 'WPMS_SMTP_PASS', '[À COMPLÉTER : saisi directement sur le serveur, jamais dans le dépôt]' );
   define( 'WPMS_MAIL_FROM', '[À COMPLÉTER : même adresse que WPMS_SMTP_USER]' );
   define( 'WPMS_MAIL_FROM_FORCE', true );
   define( 'WPMS_MAIL_FROM_NAME', 'Optique de la Place' );
   define( 'WPMS_MAIL_FROM_NAME_FORCE', true );
   ```

   L’adresse d’expédition doit être **la même** que l’identifiant SMTP : o2switch, comme la plupart des serveurs, refuse ou pénalise un expéditeur différent.
3. WP Mail SMTP › **Réglages** : les champs apparaissent grisés avec la mention qu’ils sont définis dans wp-config.php. Mailer : « Autre SMTP » (Other SMTP).
4. Onglet **Divers / Misc** : désactiver les rapports par e-mail et les statistiques d’usage (« Allow Usage Tracking » : non) ; ne pas activer le journal des e-mails (il stockerait le contenu des mails, donc des données clients, dans la base).
5. WP Mail SMTP › **Outils › Test e-mail** : envoyer à une adresse **personnelle** (pas @optiquedelaplace.com avant la bascule). Attendu : « Test HTML e-mail sent successfully » et l’e-mail en boîte de réception.
6. Dans l’e-mail reçu (Gmail : ⋮ › « Afficher l’original ») : lire `SPF`, `DKIM`, `DMARC`. Avant la bascule DNS, seuls les enregistrements publiés dans l’ancienne zone comptent : voir partie 5.
7. Score global : envoyer le test à l’adresse fournie par https://www.mail-tester.com et viser 9/10 ou plus.

Si le test échoue :

| Message | Cause probable | Correction |
| --- | --- | --- |
| Could not authenticate | Identifiant ou mot de passe | Identifiant = adresse complète ; régénérer le mot de passe de la boîte dans cPanel et le recopier |
| Connection timed out / refused | Port ou chiffrement | 465 + `ssl`, ou 587 + `tls` (changer `WPMS_SMTP_PORT` et `WPMS_SSL`) |
| Certificat invalide | Hôte `mail.optiquedelaplace.com` utilisé avant la bascule | Utiliser le nom de serveur o2switch relevé dans Connect Devices |

## 5. SPF, DKIM et DMARC (outil de délivrabilité de cPanel)

Ces trois enregistrements DNS prouvent que les e-mails « @optiquedelaplace.com » viennent bien de chez o2switch. Ils se publient **dans la zone DNS qui fait foi** : chez l’agence tant que le domaine n’a pas basculé, chez o2switch ensuite.

### 5.1 Relever les valeurs proposées par cPanel

cPanel › **Délivrabilité des e-mails** (Email Deliverability) › ligne `optiquedelaplace.com` › **Gérer** (Manage).

- **DKIM** : cPanel affiche le nom (`default._domainkey.optiquedelaplace.com`) et une longue valeur `v=DKIM1; k=rsa; p=…`. Copier la valeur entière dans le relevé de bascule (ce n’est pas un secret : c’est la clé publique).
- **SPF** : cPanel propose une valeur complète `v=spf1 … ~all`. La copier.
- **PTR** : géré par o2switch, rien à faire.

### 5.2 Avant la bascule (zone encore chez l’agence)

L’outil affiche « problème » : normal, il ne voit pas ces enregistrements dans la zone de l’agence. Deux possibilités :

- **Ne rien faire** maintenant, et les publier chez o2switch à la bascule (5.3). Les e-mails du site envoyés en staging pourront arriver en spam : sans conséquence, ce sont des tests.
- Ou, si l’agence accepte de modifier sa zone : lui demander d’**ajouter le DKIM o2switch** et de **fusionner le SPF** (voir ci-dessous). Utile seulement si le site est mis en ligne (A) longtemps avant la bascule des MX.

### 5.3 À la bascule (zone chez o2switch)

1. Délivrabilité des e-mails › Gérer › **Installer l’enregistrement suggéré** pour DKIM, puis pour SPF.
2. **Un seul enregistrement SPF** est autorisé. Si la zone en contient déjà un (copié de l’ancienne zone), le **remplacer**, ne pas en ajouter un second. Pendant la période où les MX pointent encore vers l’agence, le SPF doit autoriser **les deux** serveurs d’envoi :
   ```
   v=spf1 [mécanismes proposés par cPanel] [include ou ip4 de l’ancien SPF, relevé dans le relevé DNS] ~all
   ```
   Après la bascule des MX et la fin de l’ancienne messagerie (31 décembre), revenir à la seule valeur proposée par cPanel.
3. **DMARC** : à ajouter à la main dans cPanel › **Éditeur de zone** (Zone Editor) › optiquedelaplace.com › Gérer › Ajouter un enregistrement :
   - Type : TXT
   - Nom : `_dmarc.optiquedelaplace.com.`
   - TTL : 300 pendant la bascule, 3600 ensuite
   - Valeur, pour commencer (surveillance seule, aucun mail bloqué) :
     ```
     v=DMARC1; p=none; rua=mailto:[À COMPLÉTER : adresse qui reçoit les rapports]; adkim=r; aspf=r
     ```
   - Si l’ancienne zone avait déjà un DMARC : reprendre sa politique (`p=`) si elle était plus stricte, sauf si elle bloquait des envois légitimes.
   - Après 2 à 4 semaines sans échec dans les rapports (et après le 31 décembre) : passer à `p=quarantine`. L’adresse `rua` reçoit des rapports XML quotidiens ; si c’est la boîte du magasin, créer une règle de filtrage vers un dossier « Rapports DMARC ».
4. Revenir dans Délivrabilité des e-mails : DKIM et SPF doivent être **valides** (coche verte). La propagation peut prendre jusqu’au TTL.
5. Refaire le test de la partie 4, étapes 5 à 7 : `SPF: PASS`, `DKIM: PASS`, `DMARC: PASS`.

## 6. Reconfigurer le téléphone de Jules

À faire **le lendemain de la bascule des MX** (quand les nouveaux mails arrivent chez o2switch), Jules présent, son téléphone en main.

1. **Ajouter** d’abord le nouveau compte, sans supprimer l’ancien :
   - **iPhone** : Réglages › Apps › Mail › Comptes (ou Réglages › Mail › Comptes selon la version d’iOS) › Ajouter un compte › **Autre** › Ajouter un compte Mail › nom « Optique de la Place », adresse, mot de passe de la boîte o2switch, description « Magasin o2switch » › Suivant › **IMAP** › Serveur de réception et d’envoi : le nom de serveur relevé en partie 1, identifiant = adresse complète, même mot de passe pour les deux › Suivant › Enregistrer. Puis, dans le compte › Avancé : réception SSL port 993 ; Serveur d’envoi › serveur principal › SSL activé, port 465.
   - **Android (Gmail)** : Gmail › photo de profil › Ajouter un compte › **Autre** › adresse › Configuration manuelle › **Personnel (IMAP)** › mot de passe › Serveur entrant : serveur o2switch, port 993, SSL/TLS › Serveur sortant : serveur o2switch, port 465, SSL/TLS, connexion obligatoire.
   - **Ordinateur du magasin** (si Jules y lit ses mails) : même chose dans son logiciel [À COMPLÉTER].
2. Envoyer un mail de test depuis une adresse personnelle vers l’adresse du magasin : il arrive sur le nouveau compte. Répondre : la réponse part.
3. Vérifier que les anciens mails (copiés en partie 2) sont visibles dans le nouveau compte.
4. **Après le 31 décembre seulement** (et après la seconde passe imapsync) : supprimer l’ancien compte du téléphone (Réglages › Mail › Comptes › ancien compte › Supprimer le compte). Les mails restent dans la boîte o2switch.
5. Signature des mails : la recopier depuis l’ancien compte [À COMPLÉTER].

## 7. Plan B si l’agence tarde

Si, au **lundi 21 décembre**, l’agence n’a donné ni accès IMAP ni confirmation (doc technique, « Mails ») :

1. **Copier sans l’agence** : Jules connaît son mot de passe et son téléphone donne le serveur IMAP (partie 0). Lancer imapsync (partie 2) ou Thunderbird (partie 3) **tout de suite** : c’est la parade principale, elle ne dépend pas de l’agence.
2. **Faire suivre les nouveaux mails** vers une adresse personnelle de Jules [À COMPLÉTER] jusqu’à la fin du mois, pour ne rien manquer si la bascule des MX glisse :
   - Dans le webmail actuel de l’agence [À COMPLÉTER : adresse du webmail] : chercher Paramètres › **Redirection / Transfert** (Forwarding), ou Filtres › « Rediriger vers », **en gardant une copie** dans la boîte.
   - Si le webmail ne le permet pas : le demander par écrit à l’agence (date limite : lundi 21 décembre).
   - Retirer ce transfert après la bascule des MX (sinon les mails continuent d’arriver en double).
3. **Relancer l’agence** par écrit avec une date limite (lundi 21 décembre) pour : identifiants IMAP, liste des boîtes et alias, maintien de la messagerie jusqu’à la fin de la copie, devis de prolongation au 31 janvier.
4. **Prévenir les contacts clés** (fournisseurs, mutuelles, laboratoires) seulement si l’adresse risque d’être coupée quelques jours ; l’adresse elle-même ne change pas.
5. En dernier recours, si l’ancienne boîte devient inaccessible avant la copie : les mails déjà téléchargés sur le téléphone ou un ordinateur peuvent être récupérés depuis ces appareils (Thunderbird, dossiers locaux). Ne rien supprimer sur ces appareils.

## 8. Récapitulatif des contrôles

| # | Contrôle | OK |
| --- | --- | --- |
| 1 | Boîte(s) o2switch créées, mots de passe dans le gestionnaire de Jules | ☐ |
| 2 | Routage des e-mails : Distant avant la bascule des MX | ☐ |
| 3 | 1re passe imapsync : 0 erreur, compteurs par dossier identiques | ☐ |
| 4 | WP Mail SMTP : test reçu en boîte de réception | ☐ |
| 5 | Bascule des MX faite (`dns-bascule.md`) ; Routage : Local | ☐ |
| 6 | DKIM, SPF (un seul), DMARC publiés ; Délivrabilité au vert | ☐ |
| 7 | En-têtes : SPF, DKIM, DMARC = PASS ; mail-tester ≥ 9/10 | ☐ |
| 8 | 2e passe imapsync (24 h après les MX), avant le 31 décembre | ☐ |
| 9 | Téléphone de Jules : nouveau compte, envoi et réception OK | ☐ |
| 10 | Transfert du plan B retiré ; fichiers de mots de passe supprimés | ☐ |
| 11 | Comptes liés à l’adresse vérifiés (Google, réseaux sociaux, fournisseurs) | ☐ |

# Formulaire de contact : Contact Form 7, anti-spam sans Google, mention RGPD

Procédure pas à pas pour le formulaire de la page Magasin (un seul formulaire sur le site, doc technique « Décisions techniques »).

> - Champs : **prénom, téléphone, e-mail**, et un message libre. Aucun champ médical.
> - Anti-spam **sans service Google** (pas de reCAPTCHA) et **sans cookie** : rien à déclarer dans un bandeau.
> - Les messages ne sont **pas stockés** sur le site : ils partent par e-mail au magasin, via WP Mail SMTP.
> - Valeurs propres au magasin : **[À COMPLÉTER]**.

## Ce qui n’a pas pu être vérifié

Les pages officielles (contactform7.com, wordpress.org) n’étaient pas joignables depuis l’environnement de rédaction (18 décembre 2026). À contrôler au moment de l’installation :

| Point | Ce qu’on suppose | Où vérifier |
| --- | --- | --- |
| Options anti-spam intégrées à Contact Form 7 | Quiz, liste de mots interdits (réglages de discussion de WordPress), Akismet et reCAPTCHA en option | https://contactform7.com/spam-filtering/ |
| Extension « Honeypot for Contact Form 7 » | Gratuite, maintenue, compatible avec la dernière version de CF7 | https://wordpress.org/plugins/contact-form-7-honeypot/ (date de mise à jour, « Testé jusqu’à ») |
| Option `autocomplete:` des balises CF7 | Disponible dans les versions récentes | Éditeur de formulaire CF7 (générateur de balises) |
| CF7 ne dépose pas de cookie | Vrai sans reCAPTCHA ni Akismet | Outils de développement du navigateur › Stockage, après affichage du formulaire |

## 1. Prérequis

- **WP Mail SMTP réglé et testé** (`emails-smtp.md`, partie 4). Contact Form 7 envoie avec la fonction d’envoi de WordPress, que WP Mail SMTP fait passer par la boîte o2switch.
- Adresse qui reçoit les messages : [À COMPLÉTER] (adresse du magasin, @optiquedelaplace.com).
- Adresse d’expédition du site : la même que `WPMS_MAIL_FROM` dans `wp-config.php` : [À COMPLÉTER] (par exemple site@optiquedelaplace.com).
- Pour les tests avant la bascule des MX : une **adresse personnelle** comme destinataire provisoire (voir `emails-smtp.md`, « Routage des e-mails »).

## 2. Installer Contact Form 7

1. Extensions › Ajouter › **Contact Form 7** (éditeur : Takayuki Miyoshi) › Installer › Activer.
2. Activer les mises à jour automatiques (colonne « Mises à jour auto »).
3. Contact › Formulaires de contact : supprimer « Formulaire de contact 1 » créé par défaut, ou le renommer et le remplacer entièrement (partie 3).
4. **Ne pas** connecter reCAPTCHA (Contact › Intégration) ni Akismet : ce sont des services tiers (Google, Automattic) qui reçoivent les données du visiteur.

## 3. Le formulaire

Contact › Ajouter › titre : **Contact magasin**.

### 3.1 Onglet « Formulaire »

Coller le modèle ci-dessous à la place du contenu par défaut :

```
<p class="odlp-form-intro">Une question sur une monture, des lentilles ou un rendez-vous ? Écrivez-nous, nous vous répondons rapidement. Pour un rendez-vous, vous pouvez aussi <a href="/rendez-vous/">réserver en ligne</a>.</p>

<p><label for="odlp-prenom">Prénom (obligatoire)</label>
[text* prenom id:odlp-prenom autocomplete:given-name maxlength:60]</p>

<p><label for="odlp-telephone">Téléphone (obligatoire)</label>
[tel* telephone id:odlp-telephone autocomplete:tel maxlength:20]</p>

<p><label for="odlp-email">E-mail (obligatoire)</label>
[email* email id:odlp-email autocomplete:email maxlength:120]</p>

<p><label for="odlp-message">Votre message (obligatoire)</label>
<span class="odlp-aide" id="odlp-message-aide">N’indiquez aucune information médicale : nous en parlerons en magasin.</span>
[textarea* message id:odlp-message maxlength:2000 x5]</p>

[honeypot site-web]

<p>[submit "Envoyer"]</p>

<p class="odlp-rgpd">Vos prénom, téléphone, e-mail et message servent uniquement à répondre à votre demande. Ils nous sont envoyés par e-mail et ne sont pas conservés sur le site ; nous gardons l’échange dans notre messagerie [À COMPLÉTER : durée, par exemple 3 ans après le dernier contact] puis le supprimons. Ils ne sont transmis à aucun tiers, en dehors de notre hébergeur (o2switch, en France). Vous pouvez demander l’accès, la rectification ou la suppression de vos données à [À COMPLÉTER : adresse e-mail du magasin]. En savoir plus : <a href="/confidentialite/">politique de confidentialité</a>.</p>
```

Remarques :

- `[honeypot site-web]` n’existe qu’après avoir installé l’extension de la partie 4. Si elle n’est pas installée, **retirer cette ligne** (sinon le texte s’affiche tel quel).
- **Pas de case à cocher de consentement** : pour répondre à une demande de contact, le RGPD n’exige pas de consentement (la base est la demande du visiteur) ; une **information claire** sous le formulaire suffit. Si Jules ou son conseil préfèrent une case, ajouter avant le bouton : `[acceptance rgpd] J’ai lu l’information ci-dessous sur l’utilisation de mes données. [/acceptance]` (sans la précocher).
- Le lien `/confidentialite/` suppose l’adresse créée par le thème : la vérifier (Pages › Confidentialité › Permalien).
- Le style (noir et blanc, contrastes AA, focus visible) est porté par le thème : ne rien ajouter ici. Pour un lien entre l’aide et le champ message, la tâche thème peut ajouter `aria-describedby="odlp-message-aide"` en JavaScript, CF7 ne le proposant pas directement.

### 3.2 Onglet « E-mail »

| Champ | Valeur |
| --- | --- |
| À | [À COMPLÉTER : adresse du magasin] (adresse personnelle provisoire pour les tests avant la bascule des MX) |
| De | `Site Optique de la Place <[À COMPLÉTER : même adresse que WPMS_MAIL_FROM]>` |
| Objet | `Message du site : [prenom]` |
| En-têtes additionnels | `Reply-To: [prenom] <[email]>` |
| Corps du message | voir ci-dessous |
| Utiliser le type de contenu HTML | Non |
| Pièces jointes | Aucune |

Corps du message :

```
Nouveau message envoyé depuis le formulaire de la page Magasin.

Prénom : [prenom]
Téléphone : [telephone]
E-mail : [email]

Message :
[message]

--
Pour répondre, utilisez simplement « Répondre » : la réponse part vers [email].
Ce message n’est pas conservé sur le site.
```

Ne **jamais** mettre `[email]` dans le champ « De » : l’adresse du visiteur n’est pas autorisée à envoyer depuis o2switch (SPF/DMARC échoueraient et le message irait en spam). C’est le rôle de `Reply-To`.

**E-mail (2)** (accusé de réception au visiteur) : **laisser désactivé**. Un robot pourrait s’en servir pour faire envoyer des mails par le site à n’importe quelle adresse.

### 3.3 Onglet « Messages »

Remplacer les textes affichés au visiteur :

| Situation | Texte |
| --- | --- |
| Envoi réussi | Merci, votre message est bien parti. Nous vous répondons rapidement. |
| Échec de l’envoi | Le message n’a pas pu partir. Merci de réessayer ou de nous appeler au [À COMPLÉTER : téléphone du magasin]. |
| Erreur de validation | Certains champs sont à corriger, ils sont signalés ci-dessus. |
| Message considéré comme spam | Le message n’a pas pu partir. Merci de nous appeler au [À COMPLÉTER : téléphone du magasin]. |
| Champ obligatoire | Ce champ est obligatoire. |
| Champ trop long | Ce champ est trop long. |
| E-mail invalide | Cette adresse e-mail ne semble pas valide. |
| Téléphone invalide | Ce numéro de téléphone ne semble pas valide. |

### 3.4 Onglet « Paramètres additionnels »

```
skip_mail: off
```

(Aucune autre option. Ne pas mettre `subscribers_only` : le formulaire doit rester ouvert à tous.)

Enregistrer. Copier le code court affiché (`[contact-form-7 id="…" title="Contact magasin"]`).

## 4. Anti-spam sans service Google

Trois couches, de la plus discrète à la plus visible. Commencer par les deux premières ; ajouter la troisième seulement si du spam passe encore.

### 4.1 Pot de miel (honeypot) — recommandé

Un champ invisible pour les humains (et ignoré par les lecteurs d’écran) que les robots remplissent : le message est alors rejeté. Aucun cookie, aucun service extérieur, aucune gêne pour le visiteur.

1. Extensions › Ajouter › **Honeypot for Contact Form 7** › Installer › Activer. Vérifier avant sur sa page qu’elle est maintenue (voir « Ce qui n’a pas pu être vérifié »). Mises à jour automatiques activées.
2. La balise `[honeypot site-web]` du modèle (3.1) active le piège. Dans les réglages de l’extension (Contact › Honeypot, si présent) : garder les options par défaut, activer l’option de **contrôle du temps de remplissage** si elle existe (un formulaire rempli en moins de 3 secondes est un robot).
3. Si l’extension n’est plus maintenue : la retirer, enlever la ligne `[honeypot site-web]`, et passer directement à 4.3.

### 4.2 Liste de mots interdits (intégrée à WordPress et CF7)

Contact Form 7 utilise la liste des **Réglages › Discussion › Mots interdits dans les commentaires** (Disallowed Comment Keys). Un message qui en contient un est traité comme spam.

Liste de départ (un par ligne) :

```
viagra
casino
crypto
bitcoin
seo services
backlinks
loan
porn
```

Ne pas ajouter de mots qu’un vrai client pourrait écrire (« lunettes », « prix », « promo »…). Les commentaires étant désactivés par le thème, cette liste ne sert qu’au formulaire.

### 4.3 Question simple (quiz) — seulement si nécessaire

Si du spam passe malgré 4.1 et 4.2, ajouter avant le bouton :

```
<p><label for="odlp-quiz">Question anti-robot (un mot) :</label>
[quiz anti-robot id:odlp-quiz "Quelle est la couleur du lait ?|blanc"]</p>
```

CF7 affiche la question et compare la réponse en ignorant, en principe, majuscules et espaces (**à vérifier** au test : taper « Blanc » doit passer). Si « blanche » est refusé, reformuler la question pour n’avoir qu’une réponse possible.

C’est accessible (texte simple, pas d’image), sans cookie et sans service extérieur. Ne pas utiliser d’image à recopier (Really Simple CAPTCHA) : inaccessible aux personnes malvoyantes, ce qui serait malvenu chez un opticien.

## 5. Placer le formulaire

1. Pages › **Magasin** (créée par le thème) › Modifier.
2. Ajouter un bloc **Code court** à l’endroit prévu par la maquette et coller `[contact-form-7 id="…" title="Contact magasin"]`. Si le gabarit du thème affiche déjà le formulaire (via un réglage du Customizer ou un code court fixe), voir avec la tâche thème plutôt que de le doubler.
3. Mettre à jour.

Optionnel (performance) : Contact Form 7 charge son CSS et son JavaScript sur toutes les pages. La tâche thème peut les limiter à la page Magasin avec les filtres `wpcf7_load_js` et `wpcf7_load_css` (à décider côté thème, rien à faire ici).

## 6. Données et RGPD

- **Rien n’est stocké dans la base** : Contact Form 7 n’enregistre pas les messages. Ne pas installer d’extension de stockage (« Flamingo », « CFDB »…) : elle conserverait des données clients sur le site.
- WP Mail SMTP : **journal des e-mails désactivé** (`emails-smtp.md`, partie 4), pour la même raison.
- Les messages vivent dans la **boîte mail du magasin** chez o2switch : appliquer la durée de conservation annoncée dans la mention ([À COMPLÉTER]) en supprimant une fois par an les anciens échanges (rappel dans l’agenda de Jules).
- À reporter dans la **politique de confidentialité** (dossier `legal/`, tâche séparée) : finalité (répondre aux demandes), données (prénom, téléphone, e-mail, message), destinataire (le magasin), hébergeur (o2switch, France), durée, droits et contact, absence de cookie.

## 7. Test

Sur le site de test d’abord (destinataire = adresse personnelle), puis le jour de la bascule (destinataire = adresse du magasin).

| # | Action | Attendu | OK |
| --- | --- | --- | --- |
| 1 | Ouvrir la page Magasin | Formulaire avec Prénom, Téléphone, E-mail, Message ; mention RGPD et lien vers la confidentialité ; aucune autre case | ☐ |
| 2 | Envoyer vide | Messages d’erreur en français sous chaque champ obligatoire ; le focus va au premier champ en erreur | ☐ |
| 3 | E-mail `abc`, téléphone `xyz` | « Cette adresse e-mail ne semble pas valide », « Ce numéro … ne semble pas valide » | ☐ |
| 4 | Envoi normal (prénom, 06…, adresse personnelle, message) | « Merci, votre message est bien parti » | ☐ |
| 5 | Boîte du destinataire | Message reçu **en boîte de réception**, expéditeur « Site Optique de la Place », objet « Message du site : <prénom> » | ☐ |
| 6 | Cliquer « Répondre » | La réponse est adressée au visiteur, pas au site | ☐ |
| 7 | En-têtes du message reçu | SPF et DKIM = PASS (DMARC PASS après la bascule DNS) | ☐ |
| 8 | Message contenant « casino » | Rejeté comme spam (message « n’a pas pu partir… appelez-nous ») | ☐ |
| 9 | Pot de miel : outils de développement › rendre visible et remplir le champ caché `site-web`, envoyer | Rejeté comme spam | ☐ |
| 10 | Outils de développement › Stockage › Cookies, après affichage et envoi | Aucun cookie déposé par le formulaire | ☐ |
| 11 | Base de données (Outils › Santé du site, ou phpMyAdmin) | Aucune table ni entrée de stockage des messages | ☐ |
| 12 | Clavier seul (Tab, Maj+Tab, Entrée) | Tous les champs et le bouton accessibles, focus visible, ordre logique | ☐ |
| 13 | Mobile (375 px), zoom à 200 % | Lisible, rien ne déborde, clavier téléphone adapté (numérique pour le téléphone, @ pour l’e-mail) | ☐ |
| 14 | Lecteur d’écran (VoiceOver ou NVDA), rapide | Chaque champ annoncé avec son libellé ; le champ pot de miel n’est pas annoncé | ☐ |
| 15 | Jour de la bascule : remettre l’adresse du magasin dans « À », refaire le test 4–7 | Reçu dans la boîte o2switch du magasin | ☐ |

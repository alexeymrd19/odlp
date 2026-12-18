# config : procédures de configuration

Procédures pas à pas pour cPanel o2switch et WordPress. Toute valeur propre au client est marquée **[À COMPLÉTER]** ; aucun mot de passe ni code de transfert ne s’écrit dans ce dépôt.

| Fichier | Contenu |
| --- | --- |
| [dns-bascule.md](dns-bascule.md) | Relevé de la zone, transfert du domaine (code EPP), ordre des changements (A puis MX), contrôles, retour arrière avant le 31 décembre |
| [emails-smtp.md](emails-smtp.md) | Boîte o2switch (même adresse), copie des anciens mails (imapsync, Thunderbird), WP Mail SMTP, SPF/DKIM/DMARC, téléphone de Jules, plan B |
| [reservation.md](reservation.md) | Bookly (plan B : LatePoint) : motifs, horaires, champs, e-mails, Google Agenda, annulation et report, préremplissage, scénario de test |
| [formulaire-contact.md](formulaire-contact.md) | Contact Form 7, anti-spam sans Google, mention RGPD, test |
| [scripts/releve-dns.sh](scripts/releve-dns.sh) | Script `dig` qui exporte la zone actuelle (texte + CSV) |
| [snippets/odlp-reservation.php](snippets/odlp-reservation.php) | Extension « mu-plugin » : code court `[odlp_reservation]`, préremplit motif et marque depuis `?motif=` et `?marque=` |

Ordre conseillé : `emails-smtp.md` (boîte + copie) et `dns-bascule.md` partie 1 (relevé) dès maintenant ; puis `reservation.md` et `formulaire-contact.md` en staging ; enfin la bascule.

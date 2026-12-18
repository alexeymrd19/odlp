# Statut du projet (18 déc. 2026, soir)

## Fait
- Compte o2switch payé (offre Cloud, domaine à transférer plus tard). WordPress et boîte mail à installer dans cPanel par Alexandre avec Jules.
- PR #1 `odlp/legal` : mentions légales, confidentialité, infos à fournir (références légales à vérifier, aucune source officielle consultée).
- PR #2 `odlp/config` : réservation (Bookly), mails/SMTP, DNS, formulaire de contact, mu-plugin `?motif=&marque=`. Relevé DNS non fait : lancer `config/scripts/releve-dns.sh` depuis un ordinateur.
- PR #3 `odlp/theme` : thème `odlp-theme` + `build-zip.sh`. Corrections demandées à la session thème : base d'URL des marques `/lunettes/` (au lieu de `/marques/`) et `marques.csv` rempli (34 marques, familles du site actuel).
- Branche `odlp/redirections` : session en cours (CSV de 190 URL, .htaccess, scripts de vérification, checklist SEO).

## À faire avec Jules (voir docs/optique-de-la-place-jules.md, « Fiche de la soirée »)
1. Mail à l'agence : DÉJÀ ENVOYÉ le 18 déc. Attendre la réponse (code de transfert, zone DNS, IMAP) ; relance avec date limite lundi 21 déc.
2. Réglages IMAP de son téléphone + mot de passe, pour copier les anciens mails.
3. Rendez-vous de janvier : dans son agenda Google ?
4. Décisions : variation A/B/C, style, police, motifs/durées/horaires, plugin de réservation, rappel, adresse de réception, tiers payant.
5. Infos légales : SIRET, forme, capital, RCS, TVA, RPPS, médiateur, RC pro.
6. Contenu : 3 marques à la une, familles de tete-lunettes / folc / julbo-junior / loumy-lunetier / ross-brown, logo HD et police, date de la séance photo, contrat et CGV de l'agence.

## Suite
- Fusionner les PR une fois relues, puis téléverser `odlp-theme.zip` (Apparence › Thèmes › Téléverser).
- Valider le site de test avec Jules avant le 23 décembre, mise en ligne V1 le 23.
- Bascule du domaine entre le 23 et le 30 décembre, redirections collées le jour J seulement.
- Dernier recours si le code de transfert tarde : prolongation de l'agence jusqu'au 31 janvier (devis demandé).

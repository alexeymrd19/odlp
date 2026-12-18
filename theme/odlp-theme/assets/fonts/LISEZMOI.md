# Polices (hébergées sur le site, RGPD)

Le thème ne fait aucun appel à Google Fonts : les fichiers sont servis depuis ce dossier.

## Déjà fournis (.woff2, sous-ensemble latin, accents français compris)

| Fichier | Police | Usage |
| --- | --- | --- |
| open-sans-variable.woff2, open-sans-variable-italic.woff2 | Open Sans (variable 300–800) | Texte courant |
| eb-garamond-variable.woff2, eb-garamond-variable-italic.woff2 | EB Garamond (variable 400–800) | Grands titres (par défaut) |
| cormorant-garamond-300-normal.woff2, -500-normal, -300-italic | Cormorant Garamond | Grands titres (option, celle de la maquette) |
| michroma-400.woff2 | Michroma | Petits titres et boutons (choix 1) |
| krona-one-400.woff2 | Krona One | Petits titres et boutons (choix 2) |
| syncopate-400.woff2, syncopate-700.woff2 | Syncopate | Petits titres et boutons (choix 3) |
| unbounded-variable.woff2 | Unbounded (variable) | Petits titres et boutons (choix 4) |

Grands titres : Cormorant Garamond (maquette) affichait les lettres accentuées décalées lors des essais (Chromium sous Linux, y compris avec le fichier servi par Google Fonts). EB Garamond, proche et sans ce défaut, est la police par défaut ; le choix se fait dans Personnaliser › Optique de la Place › Style et polices.

Source : paquets @fontsource (copies des fichiers Google Fonts), licence SIL Open Font License 1.1 (dossier licences/). Seule la police de petits titres choisie dans le Customizer est chargée.

## Ajouter ou remplacer par les .ttf de Google Fonts

Si vous préférez les fichiers d’origine (ou s’il en manque un), déposez les .ttf téléchargés sur fonts.google.com directement dans ce dossier, sans les renommer. Le thème reconnaît ces noms :

- `OpenSans-VariableFont_wdth,wght.ttf`, `OpenSans-Italic-VariableFont_wdth,wght.ttf`
- `EBGaramond-VariableFont_wght.ttf`, `EBGaramond-Italic-VariableFont_wght.ttf`
- `CormorantGaramond-Light.ttf`, `CormorantGaramond-Medium.ttf`, `CormorantGaramond-LightItalic.ttf`
- `Michroma-Regular.ttf`
- `KronaOne-Regular.ttf`
- `Syncopate-Regular.ttf`, `Syncopate-Bold.ttf`
- `Unbounded-VariableFont_wght.ttf`

Le .woff2 reste prioritaire s’il est présent, le .ttf sert de secours. Une police sans aucun fichier s’affiche avec une police système de secours, et l’administration le signale (Outils › Optique de la Place).

## Vraie police du logo

Si Jules ou l’agence retrouve la police du logo (licence web vérifiée), la déposer ici et l’ajouter à `odlp_title_fonts()` dans `inc/fonts.php`.

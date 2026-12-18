# Optique de la Place : règles du projet

- Source de vérité : docs/optique-de-la-place-jules.md (sections « Ce soir », « Stack WordPress », « Décisions techniques », « Redirections et SEO »). En cas de doute, ce doc prime.
- Cible : WordPress à jour chez o2switch (offre Cloud, cPanel, PHP 8.2+), installé par zip. V1 vitrine en ligne le 23 décembre 2026, thème complet en janvier.
- Thème classique sur mesure (gabarits PHP), CSS et JS natifs, aucun constructeur de pages, aucun framework lourd. Polices hébergées en local (RGPD).
- Tout texte visible est en français. Style « Noir galerie » : noir et blanc, contrastes AA. Zoom mobile autorisé.
- Choix encore ouverts avec Jules (variation d'accueil A/B/C, police des petits titres, couleur d'accent, plugin de réservation) : rendre configurable (Customizer), ne jamais trancher à sa place.
- Aucun champ médical dans les formulaires ; collecter seulement prénom, téléphone, e-mail.
- Jamais d'identifiant, de mot de passe ni de donnée personnelle réelle de Jules dans le dépôt : mettre des marqueurs [À COMPLÉTER].
- Chaque tâche travaille sur sa branche `odlp/<sujet>` et ouvre une PR vers main. Ne pas toucher aux dossiers des autres tâches.

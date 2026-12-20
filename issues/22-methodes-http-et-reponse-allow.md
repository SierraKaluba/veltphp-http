# Issue 22 - Compléter les méthodes HTTP et annoncer les méthodes autorisées

## Metadata

- Priority: P2
- Type: Fonctionnalité / protocole HTTP
- Component: Router / Dispatcher
- Suggested file: `issues/22-methodes-http-et-reponse-allow.md`

## Context

La validation de Request accepte GET, POST, PUT, PATCH, DELETE, OPTIONS et HEAD, mais Router ne fournit que `get()` et `post()`. Les méthodes acceptées par la validation ne peuvent donc pas être déclarées normalement.

Quand un chemin existe avec une autre méthode, le routeur renvoie 405 sans fournir l'en-tête `Allow`. HEAD devrait aussi pouvoir réutiliser le handler GET tout en supprimant le corps de réponse. Le traitement OPTIONS explicite de CORS ne doit pas empêcher les options ordinaires de route.

## Proposal

- Ajouter une API unique `add(method, path, handler)` et les raccourcis pour les verbes pris en charge.
- Normaliser les méthodes, refuser les méthodes non prises en charge et définir clairement le comportement HEAD/GET.
- Retourner `Allow` avec les méthodes réellement déclarées quand un chemin matche mais pas la méthode.
- Séparer le préflight CORS d'OPTIONS de la réponse OPTIONS générique du routeur.

## Acceptance criteria

- Routes PUT, PATCH, DELETE, HEAD et OPTIONS peuvent être déclarées et dispatchées.
- HEAD réutilise le résultat GET selon le contrat choisi et n'envoie aucun corps.
- Une réponse 405 contient `Allow` exact et stable.
- Tests couvrant méthodes inconnues, routes de même chemin avec plusieurs verbes et préflight CORS.

# Issue 03 - Corriger la clé du rate limiting (IP client réelle + pattern de route)

## Metadata

- Priority: P1
- Type: Sécurité
- Component: RateLimiter / Dispatcher
- Suggested file: `issues/03-ratelimiter-cle.md`

## Context

La clé actuelle est REMOTE_ADDR:path. Derrière un proxy, tous les clients partagent l'IP du proxy. Avec des routes dynamiques (/users/1, /users/2…), un attaquant contourne la limite et fait croître la mémoire.

## Proposal

- Résoudre l'IP client via trustedProxies (X-Forwarded-For) avec une méthode Request::clientIp().
- Utiliser le pattern de la route (/users/{id}) comme partie de la clé, pas le chemin brut.
- Permettre une stratégie de clé personnalisée (callable ou interface KeyResolver).

## Acceptance criteria

- Deux requêtes /users/1 et /users/2 partagent le même compteur.
- X-Forwarded-For n'est lu que depuis un proxy de confiance.
- Tests couvrant proxy de confiance, proxy inconnu et route dynamique.

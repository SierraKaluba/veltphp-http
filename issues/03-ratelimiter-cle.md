# Issue 03 - Corriger la clé du rate limiting (IP client réelle + pattern de route)

## Metadata

- Priority: P1
- Type: Sécurité
- Component: RateLimiter / Dispatcher
- Suggested file: `issues/03-ratelimiter-cle.md`

## Context

La clé actuelle est REMOTE_ADDR:path. Derrière un proxy, tous les clients partagent l'IP du proxy. Avec des routes dynamiques (/users/1, /users/2…), un attaquant contourne la limite et fait croître la mémoire.

La résolution IP ne doit jamais faire confiance à `X-Forwarded-For` uniquement parce que l'en-tête est présent. Le pair TCP (`REMOTE_ADDR`) doit être vérifié contre les proxies de confiance, puis la chaîne transférée doit être analysée selon une règle documentée. Cette politique doit être cohérente avec la validation de `Host`/`X-Forwarded-Host`.

## Proposal

- Résoudre l'IP client via trustedProxies (X-Forwarded-For) avec une méthode Request::clientIp().
- Utiliser le pattern de la route (/users/{id}) comme partie de la clé, pas le chemin brut.
- Permettre une stratégie de clé personnalisée (callable ou interface KeyResolver).
- Lire la liste des proxies de confiance depuis la configuration HTTP et ignorer les en-têtes forwarded d'un pair non approuvé.
- Documenter la sélection d'une IP dans une chaîne `X-Forwarded-For` multi-proxy et le traitement des valeurs privées ou malformées.

## Acceptance criteria

- Deux requêtes /users/1 et /users/2 partagent le même compteur.
- X-Forwarded-For n'est lu que depuis un proxy de confiance.
- Tests couvrant proxy de confiance, proxy inconnu et route dynamique.
- Une chaîne forwarded malformée ou une adresse usurpée ne permet pas de contourner la politique.
- Les tests vérifient la cohérence entre adresse du pair, proxy de confiance et hôte transféré.

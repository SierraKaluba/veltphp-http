# Issue 02 - Introduire une RateLimiterStoreInterface (APCu, fichier, Redis)

## Metadata

- Priority: P1
- Type: Bug / limitation
- Component: RateLimiter
- Suggested file: `issues/02-ratelimiter-store.md`

## Context

Le RateLimiter garde ses timestamps en mémoire du processus. Sous PHP-FPM, l'état est perdu à chaque requête : la limitation est de fait inopérante, et elle n'est jamais partagée entre workers.

## Proposal

- Créer RateLimiterStoreInterface (hit(key, window): count, reset(key)).
- Fournir InMemoryStore (tests), ApcuStore et FileStore ; documenter une implémentation Redis.
- RateLimiter reçoit le store par constructeur ; InMemoryStore reste la valeur par défaut avec un avertissement dans la doc.

## Acceptance criteria

- Le limiteur fonctionne entre deux requêtes PHP-FPM avec ApcuStore.
- Tests unitaires sur chaque store (fenêtre, expiration, remise à zéro).
- La doc explique quel store choisir selon l'hébergement.

# Issue 02 - Introduire une RateLimiterStoreInterface (APCu, fichier, Redis)

## Metadata

- Priority: P1
- Type: Bug / limitation
- Component: RateLimiter
- Suggested file: `issues/02-ratelimiter-store.md`

## Context

Le RateLimiter garde ses timestamps en mémoire du processus. Sous PHP-FPM, l'état est perdu à chaque requête : la limitation est de fait inopérante, et elle n'est jamais partagée entre workers.

Le stockage conserve aussi une entrée par clé sans limite de cardinalité. Comme la clé actuelle contient le chemin brut, des chemins dynamiques ou contrôlés par le client peuvent faire croître la mémoire d'un processus long-running.

## Proposal

- Créer RateLimiterStoreInterface (hit(key, window): count, reset(key)).
- Fournir InMemoryStore (tests), ApcuStore et FileStore ; documenter une implémentation Redis.
- RateLimiter reçoit le store par constructeur ; InMemoryStore reste la valeur par défaut avec un avertissement dans la doc.
- Ajouter une politique d'expiration/purge et une limite de cardinalité au stockage mémoire ; ne pas garder les clés expirées.
- Définir le comportement configurable en cas d'indisponibilité du store (fail-open ou fail-closed) et le documenter.

## Acceptance criteria

- Le limiteur fonctionne entre deux requêtes PHP-FPM avec ApcuStore.
- Tests unitaires sur chaque store (fenêtre, expiration, remise à zéro).
- Des clés uniques successives n'entraînent pas une croissance mémoire sans borne dans le store mémoire.
- Le comportement en cas d'erreur du store est testé et documenté.
- La doc explique quel store choisir selon l'hébergement.

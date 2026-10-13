# Issue 06 - Fixer la durée de vie de Request dans le conteneur (une instance par cycle)

## Metadata

- Priority: P1
- Type: Conception
- Component: HttpServiceProvider
- Suggested file: `issues/06-request-duree-de-vie.md`

## Context

Request est enregistrée en binding : chaque résolution recapture les superglobales. Le Request vu par un middleware, un service et le Dispatcher peut donc être une instance différente.

## Proposal

- Résoudre une seule fois par cycle (singleton réinitialisé à chaque dispatch, ou scoped).
- Faire passer la Request du Dispatcher au contexte du conteneur pendant le traitement.
- Garder Request::capture() pour le front controller et les tests.

## Acceptance criteria

- Dans un même cycle, container->get(Request::class) renvoie la même instance.
- Un test de non-régression le vérifie.
- La doc d'intégration décrit le comportement.

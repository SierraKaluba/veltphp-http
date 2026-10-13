# Issue 15 - Décider de la position vis-à-vis de PSR-7 / PSR-15 / PSR-17

## Metadata

- Priority: P2
- Type: Décision d'architecture
- Component: Global
- Suggested file: `issues/15-decision-psr.md`

## Context

Le package définit ses propres Request, Response et MiddlewareInterface. Cela limite l'interopérabilité avec l'écosystème (middlewares tiers, tests, clients).

## Proposal

- Choisir : API propre assumée ou compatibilité PSR.
- Si compatibilité : adaptateurs PSR-7/15 plutôt que réécriture du cœur.
- Consigner la décision dans un ADR (docs/adr).

## Acceptance criteria

- ADR rédigé et référencé dans le README.
- Si adaptateurs : un middleware PSR-15 fonctionne dans le Pipeline (test).

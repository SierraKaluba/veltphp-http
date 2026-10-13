# Issue 04 - Détection stricte des routes API (éviter /apiary) et groupes explicites

## Metadata

- Priority: P1
- Type: Bug
- Component: Router / ResponseFactory
- Suggested file: `issues/04-detection-routes-api.md`

## Context

Une route est marquée API si son chemin « commence par /api ». /apiary ou /apiculture seraient donc traitées comme API (JSON, enveloppe d'erreur), ce qui est inattendu.

## Proposal

- Considérer comme API uniquement /api ou /api/….
- Permettre de forcer le mode via la route : ->api() / ->web(), ou via un groupe.
- Documenter la règle.

## Acceptance criteria

- /apiary est une route web.
- ->api() et ->web() ont priorité sur la détection par préfixe.
- Tests sur les trois cas.

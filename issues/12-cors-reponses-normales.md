# Issue 12 - Appliquer automatiquement le CORS aux réponses normales avec Vary: Origin

## Metadata

- Priority: P2
- Type: Sécurité
- Component: Dispatcher / Request
- Suggested file: `issues/12-cors-reponses-normales.md`

## Context

Seul le preflight OPTIONS est géré automatiquement. Pour une réponse normale, l'application doit appeler corsHeaders() à la main.

## Proposal

- Ajouter les en-têtes Access-Control-* aux réponses d'une origine autorisée.
- Toujours ajouter Vary: Origin lorsque la réponse dépend de l'origine.
- Garder le refus par défaut et l'absence de wildcard avec credentials.

## Acceptance criteria

- Origine autorisée, refusée et absente sont testées.
- Vary: Origin est présent dans les réponses concernées.

# Issue 18 - Documenter les codes d'erreur, le guide de production et un CHANGELOG

## Metadata

- Priority: P3
- Type: Documentation
- Component: Docs
- Suggested file: `issues/18-doc-erreurs-production-changelog.md`

## Context

L'enveloppe d'erreur est montrée sur un seul exemple (resource_not_found) ; les autres codes ne sont pas listés. Il n'y a pas de guide de mise en production ni de journal des changements.

## Proposal

- Tableau statut → code → message pour toutes les erreurs produites.
- Guide production : proxy, TLS, cookies, limites PHP (post_max_size, upload_max_filesize).
- CHANGELOG.md au format Keep a Changelog.

## Acceptance criteria

- Chaque code d'erreur du code source figure dans le tableau.
- Le guide est référencé depuis le README.

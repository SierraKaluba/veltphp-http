# Issue 13 - Accepter le token CSRF par en-tête et revérifier la comparaison en temps constant

## Metadata

- Priority: P2
- Type: Sécurité
- Component: CsrfTokenManager
- Suggested file: `issues/13-csrf-header.md`

## Context

Le token n'est lu que dans le champ _csrf_token, ce qui complique les appels AJAX/fetch.

## Proposal

- Lire aussi X-CSRF-TOKEN / X-XSRF-TOKEN.
- Vérifier l'usage de hash_equals() pour la comparaison.
- Option de rotation du token après usage.

## Acceptance criteria

- Tests : champ, en-tête, absent, invalide.
- hash_equals confirmé dans le code (ou ajouté).

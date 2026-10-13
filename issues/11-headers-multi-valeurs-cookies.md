# Issue 11 - En-têtes multi-valeurs, cookies, redirect et réponses stream/fichier

## Metadata

- Priority: P2
- Type: Fonctionnalité
- Component: Response
- Suggested file: `issues/11-headers-multi-valeurs-cookies.md`

## Context

headers() est un array<string,string> : impossible d'émettre plusieurs Set-Cookie. L'API de statut/en-tête mélange lecture et écriture (status() vs status(201)) et la mutabilité n'est pas documentée.

## Proposal

- Passer à array<string, list<string>> pour les en-têtes.
- Ajouter Cookie / withCookie() avec secure, httpOnly, sameSite par défaut sûrs.
- Ajouter Response::redirect(), noContent(), download(), stream().
- Décider et documenter : réponses immuables (with*) ou mutables.

## Acceptance criteria

- Deux Set-Cookie sont envoyés correctement.
- Validation CRLF des en-têtes de réponse testée.
- Migration documentée dans le CHANGELOG.

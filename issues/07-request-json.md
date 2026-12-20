# Issue 07 - Parsing du corps JSON (Request::json(), body())

## Metadata

- Priority: P2
- Type: Fonctionnalité
- Component: Request
- Suggested file: `issues/07-request-json.md`

## Context

Le package ne parse pas le JSON brut : input() ne couvre que POST/formulaire. Il est donc impossible de consommer une API JSON sans code applicatif.

## Proposal

- Ajouter Request::json(?string $key = null, mixed $default = null) et rawBody().
- Retourner 415 si le Content-Type est incorrect et 400 si le JSON est invalide.
- Respecter maxBodySize et une profondeur maximale de JSON.
- Mesurer les octets réellement reçus, y compris pour JSON et formulaires imbriqués ; ne pas estimer la taille en convertissant les valeurs en chaînes.
- Définir le comportement des corps vides, déjà lus et des encodages non pris en charge.

## Acceptance criteria

- JSON valide, invalide, vide, trop gros et mauvais Content-Type sont testés.
- La limite s'applique aux octets bruts et ne peut pas être contournée par des champs imbriqués ou par l'absence de `Content-Length`.
- Les erreurs suivent l'enveloppe JSON documentée.

# Issue 17 - Tagger velt/kernel et supprimer la dépendance dev-main

## Metadata

- Priority: P3
- Type: Packaging
- Component: composer.json
- Suggested file: `issues/17-tag-kernel-composer.md`

## Context

Le README annonce composer require velt/http:^0.1, mais le dépôt dépend de velt/kernel en dev-main (avec un dépôt local frère). L'installation n'est pas reproductible.

## Proposal

- Publier un tag du kernel (ex. v0.1.0) et exiger ^0.1.
- Garder la repository path uniquement en développement local (composer.local.json ou doc).
- Aligner la version de velt/http.

## Acceptance criteria

- composer install fonctionne dans un projet vierge.
- composer.lock ne référence plus dev-main.

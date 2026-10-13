# Issue 19 - Mettre en place la CI (PHPUnit, PHPStan, php-cs-fixer) et des tests d'intégration kernel

## Metadata

- Priority: P3
- Type: Qualité
- Component: CI
- Suggested file: `issues/19-ci-qualite.md`

## Context

Les tests PHPUnit existent mais rien n'indique d'automatisation, d'analyse statique ni de tests de bout en bout avec le kernel.

## Proposal

- Workflow GitHub Actions sur PHP 8.2/8.3/8.4.
- PHPStan niveau élevé et php-cs-fixer en vérification.
- Tests d'intégration : provider + container + dispatch complet.

## Acceptance criteria

- La CI passe au vert sur la branche principale.
- Un badge de statut est présent dans le README.

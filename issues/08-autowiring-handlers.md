# Issue 08 - Injection automatique de dépendances dans les handlers et contrôleurs

## Metadata

- Priority: P2
- Type: Fonctionnalité
- Component: Dispatcher
- Suggested file: `issues/08-autowiring-handlers.md`

## Context

Les contrôleurs sont instanciés sans argument s'ils ne sont pas dans le conteneur, et Request n'est pas injectable dans la signature d'une méthode.

## Proposal

- Résoudre le contrôleur via le conteneur (autowiring par réflexion).
- Injecter Request et tout type résolvable dans les paramètres de la méthode, en plus des paramètres de route nommés.
- Lever une erreur claire si un paramètre n'est pas résolvable.

## Acceptance criteria

- Un contrôleur avec dépendances constructeur fonctionne.
- function show(Request $request, string $id) fonctionne.
- Cas d'échec testé (type non résolvable).

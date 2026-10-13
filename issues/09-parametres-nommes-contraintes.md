# Issue 09 - Paramètres de route nommés, contraintes et paramètres optionnels

## Metadata

- Priority: P2
- Type: Fonctionnalité
- Component: Router / Route
- Suggested file: `issues/09-parametres-nommes-contraintes.md`

## Context

Les paramètres sont passés au handler dans l'ordre de l'URL et sont toujours des chaînes. C'est fragile dès que la signature change.

## Proposal

- Associer les paramètres par nom à la signature du handler.
- Contraintes : {id:\d+}, ->where('id', '[0-9]+').
- Paramètres optionnels {page?} et wildcard {path:.*}.

## Acceptance criteria

- Un paramètre qui ne respecte pas sa contrainte donne un 404.
- L'ordre des arguments du handler n'a plus d'importance.
- Tests et exemples README ajoutés.

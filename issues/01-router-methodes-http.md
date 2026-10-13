# Issue 01 - Exposer toutes les méthodes HTTP dans le Router et renvoyer Allow sur les 405

## Metadata

- Priority: P1
- Type: Bug / incohérence
- Component: Router
- Suggested file: `issues/01-router-methodes-http.md`

## Context

Le Router n'expose que get() et post(), alors que le validateur du Dispatcher accepte PUT, PATCH, DELETE, OPTIONS et HEAD. Une API REST ne peut donc pas être déclarée proprement.

## Proposal

- Ajouter put(), patch(), delete(), options(), any() et match(array $methods, ...).
- Générer HEAD automatiquement à partir de GET.
- Sur une réponse 405, ajouter l'en-tête Allow listant les méthodes supportées pour le chemin.

## Acceptance criteria

- Chaque nouvelle méthode a un test nominal et un test d'échec.
- Un 405 contient un header Allow correct.
- Le README et la section « Limites actuelles » sont mis à jour.

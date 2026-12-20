# Issue 23 - Rendre les erreurs d'encodage JSON prévisibles

## Metadata

- Priority: P2
- Type: Robustesse
- Component: JsonResponse / ResponseFactory
- Suggested file: `issues/23-encodage-json-et-erreurs-de-serialisation.md`

## Context

`JsonResponse::json()` appelle `json_encode()` sans vérifier le résultat. En cas de données non encodables ou d'UTF-8 invalide, `json_encode()` renvoie `false`; le constructeur de Response attend une chaîne, ce qui peut provoquer un TypeError au lieu d'une réponse HTTP contrôlée. `JsonableInterface::toJson()` peut également produire une chaîne JSON invalide sans validation.

## Proposal

- Choisir un contrat explicite : exceptions JSON (par exemple `JSON_THROW_ON_ERROR`) ou réponse d'erreur contrôlée.
- Convertir les échecs de sérialisation en exception HTTP interne sans exposer les données ou les détails sensibles dans la réponse publique.
- Vérifier ou documenter le contrat de `JsonableInterface::toJson()`.
- Préserver le status et les headers attendus uniquement lorsque l'encodage réussit.

## Acceptance criteria

- Valeurs valides produisent du JSON valide et le Content-Type documenté.
- UTF-8 invalide, ressources et objets non sérialisables aboutissent à une erreur contrôlée, sans TypeError non géré ni corps `false`.
- Un résultat JSON invalide d'une implémentation JsonableInterface est traité de façon cohérente.
- Tests couvrant les erreurs de sérialisation pour succès controller et réponses d'erreur API.

# Issue 10 - JsonableInterface accepte string ou array

## Objectif
Faire evoluer le contrat `JsonableInterface` pour permettre un retour JSON sous forme de string ou de tableau, afin de rester compatible avec l'usage HTTP.

## Contexte
Le module HTTP accepte maintenant `JsonableInterface` qui peut renvoyer soit:
- une string JSON deja encodee, ou
- un tableau PHP a encoder.

Le kernel doit aligner le contrat et la documentation.

## Contenu a livrer
- Modifier `JsonableInterface` pour `toJson(): string|array`.
- Mettre a jour la doc du kernel pour refleter ce retour mixte.
- Ajuster les tests du kernel si necessaire.

## Definition de done
- Le contrat accepte `string|array`.
- La doc du kernel mentionne explicitement les deux formes.
- Les tests passent.

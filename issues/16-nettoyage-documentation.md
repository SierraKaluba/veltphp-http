# Issue 16 - Nettoyer la documentation et vérifier le fichier READMEmd

## Metadata

- Priority: P3
- Type: Documentation
- Component: Docs
- Suggested file: `issues/16-nettoyage-documentation.md`

## Context

Le document de travail contient le journal d'exécution de l'agent (Read, Completed with input…) et le titre « Integrattion http ». Le journal cite aussi un chemin src/Http/READMEmd (point manquant) qui est peut-être un fichier parasite.

## Proposal

- Retirer tout log d'agent des README.
- Corriger les fautes de titre.
- Chercher et supprimer/renommer src/Http/READMEmd s'il existe.

## Acceptance criteria

- Aucune trace de log dans les README.
- git ls-files ne contient plus de fichier mal nommé.

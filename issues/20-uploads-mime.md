# Issue 20 - Valider le type MIME réel des uploads

## Metadata

- Priority: P3
- Type: Sécurité
- Component: Request / Dispatcher
- Suggested file: `issues/20-uploads-mime.md`

## Context

La validation des uploads porte sur les noms et les tailles. Le type annoncé par le client n'est pas fiable.

## Proposal

- Contrôle via finfo sur le fichier temporaire.
- Liste blanche de types configurable par route ou globalement.
- Vérifier is_uploaded_file() et les codes d'erreur UPLOAD_ERR_*.

## Acceptance criteria

- Un fichier renommé (.php en .jpg) est refusé.
- Tests sur type autorisé, refusé et erreur d'upload.

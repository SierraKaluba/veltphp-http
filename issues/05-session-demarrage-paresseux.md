# Issue 05 - Démarrage paresseux de la session et configuration avant session_start()

## Metadata

- Priority: P1
- Type: Bug probable
- Component: PhpSessionStore
- Suggested file: `issues/05-session-demarrage-paresseux.md`

## Context

Le constructeur démarre la session PHP. Or les paramètres du cookie (secure, httpOnly, sameSite, ttl) doivent être définis avant session_start() pour s'appliquer. configureSecureDefaults() appelé après construction risque donc d'être sans effet. À vérifier dans le code.

## Proposal

- Passer les options de cookie au constructeur ou démarrer la session à la première lecture/écriture.
- Appliquer secure/httpOnly/sameSite avant session_start().
- Exposer des valeurs par défaut sûres et un test qui lit l'en-tête Set-Cookie produit.

## Acceptance criteria

- Le cookie de session émis contient Secure, HttpOnly et SameSite selon la configuration.
- Construire PhpSessionStore ne démarre pas de session tant qu'elle n'est pas utilisée.
- rotate() est testé.

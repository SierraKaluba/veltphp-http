# Issue 21 - Capturer les en-têtes CGI/PHP et isoler Request des globals

## Metadata

- Priority: P1
- Type: Bug / sécurité
- Component: Request
- Suggested file: `issues/21-capture-entetes-cgi-et-isolation-des-globals.md`

## Context

`Request::extractHeaders()` ne copie que les clés `HTTP_*`. PHP expose souvent `CONTENT_TYPE` et `CONTENT_LENGTH` sans préfixe `HTTP_`. Ces champs ne sont donc pas normalisés dans les headers capturés : la validation de longueur peut ne pas voir la taille déclarée et les consommateurs ne trouvent pas le type de contenu.

Par ailleurs, `validateSecurity()` revient lire `$_SERVER` si les headers `host` ou `origin` ne sont pas présents sur l'instance. Une Request créée avec un snapshot explicite peut ainsi dépendre de globals appartenant à une autre requête ou d'un état laissé par un test/runtime long-running.

## Proposal

- Capturer et normaliser `CONTENT_TYPE` et `CONTENT_LENGTH` selon les règles CGI/FastCGI, en plus des `HTTP_*`.
- Définir une stratégie pour les headers répétés : préserver les valeurs ou les combiner seulement quand la sémantique HTTP le permet.
- Faire lire les méthodes de Request uniquement depuis l'état capturé ; ne pas retomber sur `$_SERVER` après construction.
- Documenter l'ordre de priorité en cas de valeurs dupliquées ou contradictoires et rejeter les valeurs invalides.

## Acceptance criteria

- `Request::capture()` expose `CONTENT_TYPE` et `CONTENT_LENGTH` sous des noms de header normalisés.
- La limite de taille utilise le `CONTENT_LENGTH` fourni par PHP et rejette une valeur invalide ou trop grande.
- Une Request construite sans host/origin ne lit pas les valeurs d'un `$_SERVER` global résiduel.
- Tests couvrant headers CGI, casse, valeurs absentes, conflit avec `HTTP_*` et isolation de deux requêtes successives.

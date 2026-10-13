# Issue 10 - Groupes de routes, routes nommées, middlewares globaux et fallback

## Metadata

- Priority: P2
- Type: Fonctionnalité
- Component: Router
- Suggested file: `issues/10-groupes-nommage-middlewares-globaux.md`

## Context

Chaque route doit répéter son préfixe et ses middlewares, et il n'existe ni middleware global ni génération d'URL.

## Proposal

- $router->group(['prefix' => '/admin', 'middleware' => [...]], fn).
- ->name('users.show') et Router::url('users.show', ['id' => 1]).
- Middlewares globaux déclarés sur le Dispatcher/Router et route fallback (404 personnalisé).

## Acceptance criteria

- Ordre d'exécution documenté et testé (global, groupe, route).
- url() échoue proprement si un paramètre manque.

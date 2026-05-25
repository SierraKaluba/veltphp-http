# HTTP Integration

## Objectif
Brancher le package HTTP au kernel via un service provider dedie.

## Contenu
- HttpServiceProvider
  - Enregistre les bindings HTTP dans le container
  - Reutilise ExceptionHandlerInterface pour normaliser les erreurs
  - Utilise EventDispatcherInterface pour emettre des evenements HTTP
  - Fournit des aliases vers app, config, env, events, exceptions

## Exemple
```php
use Velt\Http\Integration\HttpServiceProvider;

$app = new Application($basePath);
$app->registerProvider(HttpServiceProvider::class);
$app->boot();
```

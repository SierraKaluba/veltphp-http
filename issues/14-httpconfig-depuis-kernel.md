# Issue 14 - Objet HttpConfig alimenté par la configuration du kernel (config('http.*'))

## Metadata

- Priority: P2
- Type: Conception
- Component: HttpServiceProvider
- Suggested file: `issues/14-httpconfig-depuis-kernel.md`

## Context

Le provider ne lit pas la config : allowedOrigins, trustedHosts, trustedProxies, maxBodySize, maxHeaderSize et le RateLimiter se passent au constructeur du Dispatcher, donc le provider ne peut pas les configurer.

## Proposal

- Créer HttpConfig (objet de valeurs) avec des défauts sûrs.
- Le provider construit HttpConfig depuis ConfigRepositoryInterface (clé http).
- Le Dispatcher reçoit HttpConfig au lieu d'une longue liste de paramètres (la signature actuelle reste supportée).

## Acceptance criteria

- Modifier config/http.php change le comportement sans toucher au code.
- Valeurs invalides rejetées avec un message clair.
- Documentation du fichier de configuration.

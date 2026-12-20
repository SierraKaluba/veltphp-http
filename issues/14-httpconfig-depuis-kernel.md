# Issue 14 - Objet HttpConfig alimenté par la configuration du kernel (config('http.*'))

## Metadata

- Priority: P2
- Type: Conception
- Component: HttpServiceProvider
- Suggested file: `issues/14-httpconfig-depuis-kernel.md`

## Context

Le provider ne lit pas la config : allowedOrigins, trustedHosts, trustedProxies, maxBodySize, maxHeaderSize et le RateLimiter se passent au constructeur du Dispatcher, donc le provider ne peut pas les configurer.

Le Dispatcher n'autorise par défaut que `localhost` et `127.0.0.1`. Le provider ne transmet aucune politique d'hôtes : une application sur un domaine public est donc rejetée, même si elle configure CORS. La confiance proxy actuelle se base sur `Host` et doit être redéfinie autour de l'adresse réelle du pair avant d'accepter les en-têtes forwarded.

## Proposal

- Créer HttpConfig (objet de valeurs) avec des défauts sûrs.
- Le provider construit HttpConfig depuis ConfigRepositoryInterface (clé http).
- Le Dispatcher reçoit HttpConfig au lieu d'une longue liste de paramètres (la signature actuelle reste supportée).
- Définir un schéma explicite pour hôtes autorisés, proxies de confiance, origines CORS, limites de requête et rate limiter.
- Normaliser et valider les hôtes (casse, port, IPv6, valeurs invalides) sans confondre hôte public, adresse du proxy et `Host` reçu.
- Exiger une déclaration explicite des domaines de production et produire une erreur de configuration claire si la politique est invalide.

## Acceptance criteria

- Modifier config/http.php change le comportement sans toucher au code.
- Valeurs invalides rejetées avec un message clair.
- Un domaine configuré passe par le provider ; un domaine inconnu est rejeté.
- Les tests couvrent ports, casse, IPv6 et en-têtes forwarded depuis un pair fiable ou non fiable.
- Documentation du fichier de configuration.

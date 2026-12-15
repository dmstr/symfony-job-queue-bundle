<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:40:38 UTC -->

# Development

[Documentation index](README.md) · [Package README](../README.md)

PHPUnit runs in a CLI-only container with PHP 8.5 and `pdo_sqlite`; no host PHP and no database server are needed:

```bash
docker compose run --rm php
```

The container runs `composer install` and then `vendor/bin/phpunit`. The same suite runs on GitHub Actions (`.github/workflows/tests.yml`) for pushes to `main`, `master` and `feature/**` and for pull requests.

The functional tests boot `tests/Functional/App/TestKernel.php`: API Platform, Doctrine on a SQLite file, the header-based authenticator `TestAuthenticator` (roles from the header `X-Test-Roles`) and `MapPermissionVoter`, a dependency-free voter that follows the contract described in [permissions.md](permissions.md). The Messenger bus has no transport, so dispatched jobs run synchronously; `EchoJobProcessor` is the test application's processor.

See also: [permissions.md](permissions.md), [processors.md](processors.md)

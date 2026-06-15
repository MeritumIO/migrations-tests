# migrations-tests

Integration tests for [meritum/migrations](https://github.com/MeritumIO/migrations). Runs the full migration lifecycle (`run`, `status`, `rollback`) against real PostgreSQL and MySQL instances.

## Requirements

- [Nix](https://nixos.org/) with flakes enabled
- [devenv](https://devenv.sh/)

## Local development

Install devenv if you haven't already:

```bash
nix profile install --accept-flake-config github:cachix/devenv/latest
```

Install dependencies:

```bash
nix develop .#php84 --command composer install
```

Start a database service by setting `DB_DRIVER` before launching devenv. Defaults to PostgreSQL when unset:

```bash
DB_DRIVER=pgsql devenv up
DB_DRIVER=mysql devenv up
```

Enter the devenv shell in a second terminal with the same driver set. All `DB_*` environment variables are injected automatically:

```bash
DB_DRIVER=pgsql devenv shell
```

Run migrations against the running service:

```bash
strata migration:run
strata migration:status
strata migration:rollback
```

### Local credentials

| Driver | Host | Port | Database | Username | Password |
|---|---|---|---|---|---|
| PostgreSQL | 127.0.0.1 | 5432 | migrations_tests | postgres | postgres |
| MySQL | 127.0.0.1 | 3306 | migrations_tests | root | _(empty)_ |

## CI

GitHub Actions runs the full lifecycle against both PostgreSQL 16 and MySQL 8 on every push and pull request, across PHP 8.4 and 8.5.

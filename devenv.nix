{ pkgs, ... }:
let
  driver = builtins.getEnv "DB_DRIVER";
  isPgsql = driver == "" || driver == "pgsql";
  isMysql = driver == "mysql";
  php = pkgs.php84.withExtensions ({ enabled, all }: enabled ++ [ all.pdo_pgsql all.pdo_mysql ]);
in {
  services.postgres = {
    enable = isPgsql;
    listen_addresses = "127.0.0.1";
    port = 5432;
    initialScript = ''
      CREATE USER postgres WITH PASSWORD 'postgres' SUPERUSER;
      CREATE DATABASE migrations_tests OWNER postgres;
    '';
  };

  services.mysql = {
    enable = isMysql;
    initialDatabases = [{ name = "migrations_tests"; }];
    settings.mysqld = {
      bind-address = "127.0.0.1";
      port = 3306;
    };
  };

  packages = [
    php
    php.packages.composer
  ];

  enterShell = ''
    export PATH="$PWD/vendor/bin:$PATH"
  '';

  env = {
    DB_HOST     = "127.0.0.1";
    DB_DATABASE = "migrations_tests";
    DB_PORT     = if isMysql then "3306" else "5432";
    DB_USERNAME = if isMysql then "root" else "postgres";
    DB_PASSWORD = if isMysql then "" else "postgres";
    APP_ENV     = "development";
  };
}

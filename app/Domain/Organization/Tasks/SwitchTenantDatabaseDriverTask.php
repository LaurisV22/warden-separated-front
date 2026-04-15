<?php

namespace App\Domain\Organization\Tasks;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Multitenancy\Concerns\UsesMultitenancyConfig;
use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\Exceptions\InvalidConfiguration;
use Spatie\Multitenancy\Tasks\SwitchTenantTask;

class SwitchTenantDatabaseDriverTask implements SwitchTenantTask
{
    use UsesMultitenancyConfig;

    public function makeCurrent(IsTenant $tenant): void
    {
        $this->setTenantConnectionConfig($tenant->getDatabaseName());
    }

    public function forgetCurrent(): void
    {
        $this->setTenantConnectionConfig(null);
    }

    protected function setTenantConnectionConfig(?string $databaseName): void
    {
        $tenantConnectionName = $this->tenantDatabaseConnectionName();

        if ($tenantConnectionName === $this->landlordDatabaseConnectionName()) {
            throw InvalidConfiguration::tenantConnectionIsEmptyOrEqualsToLandlordConnection();
        }

        if (is_null(config("database.connections.{$tenantConnectionName}"))) {
            throw InvalidConfiguration::tenantConnectionDoesNotExist($tenantConnectionName);
        }

        config([
            "database.connections.{$tenantConnectionName}.driver" => config("organizations.{$databaseName}.driver") ?? config("database.connections.{$tenantConnectionName}.driver"),
            "database.connections.{$tenantConnectionName}.url" => config("organizations.{$databaseName}.url"),
            "database.connections.{$tenantConnectionName}.host" => config("organizations.{$databaseName}.host"),
            "database.connections.{$tenantConnectionName}.port" => config("organizations.{$databaseName}.port"),
            "database.connections.{$tenantConnectionName}.database" => config("organizations.{$databaseName}.database"),
            "database.connections.{$tenantConnectionName}.username" => config("organizations.{$databaseName}.username"),
            "database.connections.{$tenantConnectionName}.password" => config("organizations.{$databaseName}.password"),
        ]);

        app('db')->extend($tenantConnectionName, function ($config, $name) use ($databaseName) {
            $config['driver'] = config("organizations.{$databaseName}.driver") ?? ($config['driver'] ?? null);
            $config['url'] = config("organizations.{$databaseName}.url");
            $config['host'] = config("organizations.{$databaseName}.host");
            $config['port'] = config("organizations.{$databaseName}.port");
            $config['database'] = config("organizations.{$databaseName}.database");
            $config['username'] = config("organizations.{$databaseName}.username");
            $config['password'] = config("organizations.{$databaseName}.password");

            return app('db.factory')->make($config, $name);
        });

        DB::purge($tenantConnectionName);

        // Octane will have an old `db` instance in the Model::$resolver.
        Model::setConnectionResolver(app('db'));
    }
}

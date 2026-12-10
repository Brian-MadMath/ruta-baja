<?php

namespace Tests\Support;

use Closure;
use Illuminate\Container\Container;
use Illuminate\Database\Connection;
use Illuminate\Database\Connectors\ConnectionFactory;

/**
 * Connection factory used by every automated test application (S0-T06).
 *
 * It asks the preflight to authorize a connection configuration before any connection object, connector or
 * PDO exists. A refused connection is therefore never constructed and never cached by the database manager,
 * so resolving it again is refused again.
 */
final class GuardedConnectionFactory extends ConnectionFactory
{
    /**
     * @param  Closure(array<array-key, mixed>, string): void  $authorize
     */
    public function __construct(Container $container, private readonly Closure $authorize)
    {
        parent::__construct($container);
    }

    /**
     * @param  array<array-key, mixed>  $config
     * @param  string|null  $name
     */
    public function make(array $config, $name = null): Connection
    {
        ($this->authorize)($config, (string) ($name ?? ($config['name'] ?? '')));

        return parent::make($config, $name);
    }
}

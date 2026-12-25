<?php

namespace App\Database;

use Illuminate\Database\Connectors\MySqlConnector;
use PDOException;

/** The database of the host is sometimes away for a moment. A short wait is better than an error page. */
class PatientMySqlConnector extends MySqlConnector
{
    private const WAIT_MS = [100, 300, 700];

    public function createConnection($dsn, array $config, array $options)
    {
        // Only "no connection", a wrong password is reported at once.
        return retry(self::WAIT_MS, fn () => parent::createConnection($dsn, $config, $options), 0,
            fn ($e) => $e instanceof PDOException && in_array((int) ($e->errorInfo[1] ?? $e->getCode()), [2002, 2003, 2006, 2013, 1040, 1203, 1226], true));
    }
}

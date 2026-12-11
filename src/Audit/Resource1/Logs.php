<?php

declare(strict_types=1);

namespace InfobipSDK\Audit\Resource1;

final class Logs extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** GET /audit/1/logs [operationId: search-audit-logs] */
    /**
     * Search Audit Logs
     *
     * This method allows you to track and search through users' activities on the web interface.
     */
    public static function get(?\InfobipSDK\Params\Query\Audit\Resource1\Logs\Get $query = null): \InfobipSDK\Collections\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1d\SearchResultArray
    {
        return self::client()->resource(\InfobipSDK\Resources\Audit\Resource1\Logs::class)->get($query);
    }
}

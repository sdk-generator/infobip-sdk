<?php

declare(strict_types=1);

namespace InfobipSDK\Resources\Audit\Resource1;

final class Logs extends \InfobipSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/audit/1/logs',
        'security' => [
            [
                'APIKeyHeader' => [],
            ],
            [
                'Basic' => [],
            ],
            [
                'OAuth2' => [],
            ],
            [
                'IBSSOTokenHeader' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\InfobipSDK\\DTOs\\Api\\Exception',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\InfobipSDK\\DTOs\\Api\\Exception',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\InfobipSDK\\DTOs\\Api\\Exception',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\InfobipSDK\\DTOs\\Api\\Exception',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\InfobipSDK\\Collections\\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1d\\SearchResultArray',
    ];

    /**
     * Search Audit Logs
     *
     * This method allows you to track and search through users' activities on the web interface.
     */
    public function get(?\InfobipSDK\Params\Query\Audit\Resource1\Logs\Get $query = null): \InfobipSDK\Collections\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1d\SearchResultArray
    {
        /** @var \InfobipSDK\Collections\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1d\SearchResultArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}

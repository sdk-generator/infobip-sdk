<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Push\Resource1\Statistics;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'bulkId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'bulkId' => 'bulkId',
        ],
    ];

    public string $bulkId;

    public function __construct(string $bulkId)
    {
        $this->bulkId = $bulkId;
        $this->validateLevel('request');
    }
}

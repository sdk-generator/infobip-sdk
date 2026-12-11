<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Email\Resource1\Bulks\Status;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'bulkId',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'bulkId' => [
            'minLength' => 1,
        ],
    ];

    public string $bulkId {
        set {
            $this->assigning('bulkId', $value);
            $this->bulkId = $value;
        }
    }

    public function __construct(string $bulkId)
    {
        $this->bulkId = $bulkId;
        $this->validateLevel('request');
    }
}

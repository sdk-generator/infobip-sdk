<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Tts\Resource3\Bulks\Status;

final class Put extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'bulkId',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $bulkId;

    public function __construct(string $bulkId)
    {
        $this->bulkId = $bulkId;
        $this->validateLevel('request');
    }
}

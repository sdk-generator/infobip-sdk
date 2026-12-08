<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\CallLink\Resource1\Recordings\Files\ByFileId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'location' => 'location',
        ],
    ];

    public ?\InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingLocation $location;

    public function __construct(\InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingLocation|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($location !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->location = $location;
        }
        $this->validateLevel('request');
    }
}

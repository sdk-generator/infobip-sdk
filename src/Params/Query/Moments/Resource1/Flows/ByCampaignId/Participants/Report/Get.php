<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Moments\Resource1\Flows\ByCampaignId\Participants\Report;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'operationId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'entityId' => 'entityId',
            'operationId' => 'operationId',
        ],
    ];

    public ?string $applicationId;
    public ?string $entityId;
    public string $operationId;

    public function __construct(string $operationId, string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        $this->operationId = $operationId;
        $this->validateLevel('request');
    }
}

<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Sms\Resource1\Inbox\Reports;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'campaignReferenceId' => 'campaignReferenceId',
            'entityId' => 'entityId',
            'limit' => 'limit',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'format' => 'int32',
        ],
    ];

    public ?string $applicationId;
    public ?string $campaignReferenceId;
    public ?string $entityId;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $campaignReferenceId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($campaignReferenceId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->campaignReferenceId = $campaignReferenceId;
        }
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->validateLevel('request');
    }
}

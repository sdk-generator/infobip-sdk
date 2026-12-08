<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\KakaoSangdam\Resource1\Reports;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'bulkId' => 'bulkId',
            'campaignReferenceId' => 'campaignReferenceId',
            'entityId' => 'entityId',
            'limit' => 'limit',
            'messageId' => 'messageId',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 1000,
            'format' => 'int32',
        ],
    ];

    public ?string $applicationId;
    public ?string $bulkId;
    public ?string $campaignReferenceId;
    public ?string $entityId;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $messageId;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $campaignReferenceId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $messageId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($bulkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->bulkId = $bulkId;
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
        if ($messageId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->messageId = $messageId;
        }
        $this->validateLevel('request');
    }
}

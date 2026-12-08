<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\MessagesApi\Resource1\Inbound;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'channel',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'campaignReferenceId' => 'campaignReferenceId',
            'channel' => 'channel',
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
    public \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\InboundMoGetEndpointChannel $channel;
    public ?string $entityId;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }

    public function __construct(\InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f\InboundMoGetEndpointChannel $channel, string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $campaignReferenceId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($campaignReferenceId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->campaignReferenceId = $campaignReferenceId;
        }
        $this->channel = $channel;
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->validateLevel('request');
    }
}

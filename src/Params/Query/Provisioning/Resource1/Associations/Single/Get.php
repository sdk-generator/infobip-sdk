<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Provisioning\Resource1\Associations\Single;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'applicationId',
        'channel',
        'resourceId',
        'resourceType',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'channel' => 'channel',
            'entityId' => 'entityId',
            'resourceId' => 'resourceId',
            'resourceType' => 'resourceType',
        ],
    ];

    protected const array VALIDATION = [
        'applicationId' => [
            'maxLength' => 255,
        ],
        'entityId' => [
            'maxLength' => 255,
        ],
        'resourceId' => [
            'maxLength' => 255,
        ],
    ];

    public string $applicationId {
        set {
            $this->assigning('applicationId', $value);
            $this->applicationId = $value;
        }
    }
    public \InfobipSDK\Enums\N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342b\ChannelType $channel;
    public ?string $entityId {
        set {
            $this->assigning('entityId', $value);
            $this->entityId = $value;
        }
    }
    public string $resourceId {
        set {
            $this->assigning('resourceId', $value);
            $this->resourceId = $value;
        }
    }
    public \InfobipSDK\Enums\N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342b\ResourceType $resourceType;

    public function __construct(string $applicationId, \InfobipSDK\Enums\N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342b\ChannelType $channel, string $resourceId, \InfobipSDK\Enums\N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342b\ResourceType $resourceType, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->applicationId = $applicationId;
        $this->channel = $channel;
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        $this->resourceId = $resourceId;
        $this->resourceType = $resourceType;
        $this->validateLevel('request');
    }
}

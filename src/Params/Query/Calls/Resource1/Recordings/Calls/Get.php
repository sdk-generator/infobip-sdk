<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Calls\Resource1\Recordings\Calls;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'callId' => 'callId',
            'callsConfigurationId' => 'callsConfigurationId',
            'direction' => 'direction',
            'endTimeBefore' => 'endTimeBefore',
            'endpointIdentifier' => 'endpointIdentifier',
            'endpointType' => 'endpointType',
            'entityId' => 'entityId',
            'location' => 'location',
            'page' => 'page',
            'size' => 'size',
            'startTimeAfter' => 'startTimeAfter',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
        'size' => [
            'minimum' => 1,
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    public ?string $applicationId;
    public ?string $callId;
    public ?string $callsConfigurationId;
    public ?\InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\CallDirection $direction;
    public ?string $endTimeBefore;
    public ?string $endpointIdentifier;
    public ?\InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\CallEndpointType $endpointType;
    public ?string $entityId;
    public ?\InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\RecordingLocation $location;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?string $startTimeAfter;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callsConfigurationId = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\CallDirection|null|\SDKGenerator\Runtime\Omitted $direction = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endTimeBefore = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endpointIdentifier = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\CallEndpointType|null|\SDKGenerator\Runtime\Omitted $endpointType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\RecordingLocation|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeAfter = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($callId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callId = $callId;
        }
        if ($callsConfigurationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callsConfigurationId = $callsConfigurationId;
        }
        if ($direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->direction = $direction;
        }
        if ($endTimeBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endTimeBefore = $endTimeBefore;
        }
        if ($endpointIdentifier !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endpointIdentifier = $endpointIdentifier;
        }
        if ($endpointType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endpointType = $endpointType;
        }
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($location !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->location = $location;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($startTimeAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startTimeAfter = $startTimeAfter;
        }
        $this->validateLevel('request');
    }
}

<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Calls\Resource1\Recordings\Conferences;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'callEndpointIdentifier' => 'callEndpointIdentifier',
            'callEndpointType' => 'callEndpointType',
            'callId' => 'callId',
            'callsConfigurationId' => 'callsConfigurationId',
            'composition' => 'composition',
            'conferenceId' => 'conferenceId',
            'conferenceName' => 'conferenceName',
            'endTimeBefore' => 'endTimeBefore',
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
    public ?string $callEndpointIdentifier;
    public ?\InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\CallEndpointType $callEndpointType;
    public ?string $callId;
    public ?string $callsConfigurationId;
    public ?bool $composition;
    public ?string $conferenceId;
    public ?string $conferenceName;
    public ?string $endTimeBefore;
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

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callEndpointIdentifier = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\CallEndpointType|null|\SDKGenerator\Runtime\Omitted $callEndpointType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callsConfigurationId = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $composition = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $conferenceId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $conferenceName = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endTimeBefore = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\RecordingLocation|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeAfter = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($callEndpointIdentifier !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callEndpointIdentifier = $callEndpointIdentifier;
        }
        if ($callEndpointType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callEndpointType = $callEndpointType;
        }
        if ($callId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callId = $callId;
        }
        if ($callsConfigurationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callsConfigurationId = $callsConfigurationId;
        }
        if ($composition !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->composition = $composition;
        }
        if ($conferenceId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->conferenceId = $conferenceId;
        }
        if ($conferenceName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->conferenceName = $conferenceName;
        }
        if ($endTimeBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endTimeBefore = $endTimeBefore;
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

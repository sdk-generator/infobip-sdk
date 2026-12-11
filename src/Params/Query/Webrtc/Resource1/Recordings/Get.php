<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Webrtc\Resource1\Recordings;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
        'size' => [
            'minimum' => 0,
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    public ?string $applicationId;
    public ?\InfobipSDK\Enums\CallTypeEnum $callType;
    public ?string $entityId;
    public ?string $identity;
    public ?\InfobipSDK\Enums\RecordingLocation\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum $location;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $phoneNumber;
    public ?string $roomId;
    public ?string $roomName;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?\InfobipSDK\Enums\RecordingSortColumn\N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eEnum $sortBy;
    public ?\InfobipSDK\Enums\SortDirectionEnum $sortDirection;
    public ?string $startTimeAfter;
    public ?string $startTimeBefore;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\CallTypeEnum|null|\SDKGenerator\Runtime\Omitted $callType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $identity = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\RecordingLocation\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $phoneNumber = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $roomId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $roomName = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\RecordingSortColumn\N7916e19109f991cfe966f390ef0d36117967291fa90eff57d8c8cb768f38352eEnum|null|\SDKGenerator\Runtime\Omitted $sortBy = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\SortDirectionEnum|null|\SDKGenerator\Runtime\Omitted $sortDirection = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeBefore = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($callType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callType = $callType;
        }
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($identity !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->identity = $identity;
        }
        if ($location !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->location = $location;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($phoneNumber !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->phoneNumber = $phoneNumber;
        }
        if ($roomId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->roomId = $roomId;
        }
        if ($roomName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->roomName = $roomName;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($sortBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortBy = $sortBy;
        }
        if ($sortDirection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sortDirection = $sortDirection;
        }
        if ($startTimeAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startTimeAfter = $startTimeAfter;
        }
        if ($startTimeBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startTimeBefore = $startTimeBefore;
        }
        $this->validateLevel('request');
    }
}

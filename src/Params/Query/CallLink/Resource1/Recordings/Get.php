<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\CallLink\Resource1\Recordings;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
        ],
        'size' => [
            'minimum' => 1,
            'maximum' => 100,
        ],
    ];

    public ?string $callLinkConfigId;
    public ?string $callLinkId;
    public ?string $destinationData;
    public ?\InfobipSDK\Enums\CallLinkDestinationEnum $destinationType;
    public ?\InfobipSDK\Enums\RecordingLocation\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum $location;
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
    public ?\InfobipSDK\Enums\RecordingSortColumn\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum $sortBy;
    public ?\InfobipSDK\Enums\SortDirectionEnum $sortDirection;
    public ?string $startTimeAfter;
    public ?string $startTimeBefore;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $callLinkConfigId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callLinkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $destinationData = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\CallLinkDestinationEnum|null|\SDKGenerator\Runtime\Omitted $destinationType = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\RecordingLocation\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\RecordingSortColumn\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Enum|null|\SDKGenerator\Runtime\Omitted $sortBy = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\SortDirectionEnum|null|\SDKGenerator\Runtime\Omitted $sortDirection = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeBefore = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($callLinkConfigId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callLinkConfigId = $callLinkConfigId;
        }
        if ($callLinkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callLinkId = $callLinkId;
        }
        if ($destinationData !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->destinationData = $destinationData;
        }
        if ($destinationType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->destinationType = $destinationType;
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

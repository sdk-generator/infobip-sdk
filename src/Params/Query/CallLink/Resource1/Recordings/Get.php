<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\CallLink\Resource1\Recordings;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'callLinkConfigId' => 'callLinkConfigId',
            'callLinkId' => 'callLinkId',
            'destinationData' => 'destinationData',
            'destinationType' => 'destinationType',
            'location' => 'location',
            'page' => 'page',
            'size' => 'size',
            'sortBy' => 'sortBy',
            'sortDirection' => 'sortDirection',
            'startTimeAfter' => 'startTimeAfter',
            'startTimeBefore' => 'startTimeBefore',
        ],
    ];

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
    public ?\InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\CallLinkDestination $destinationType;
    public ?\InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingLocation $location;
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
    public ?\InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingSortColumn $sortBy;
    public ?\InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\SortDirection $sortDirection;
    public ?string $startTimeAfter;
    public ?string $startTimeBefore;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $callLinkConfigId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callLinkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $destinationData = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\CallLinkDestination|null|\SDKGenerator\Runtime\Omitted $destinationType = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingLocation|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\RecordingSortColumn|null|\SDKGenerator\Runtime\Omitted $sortBy = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14\SortDirection|null|\SDKGenerator\Runtime\Omitted $sortDirection = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeBefore = \SDKGenerator\Runtime\Omitted::Value)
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

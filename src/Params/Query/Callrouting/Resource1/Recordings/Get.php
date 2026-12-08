<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Callrouting\Resource1\Recordings;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'correlationId' => 'correlationId',
            'endpointType' => 'endpointType',
            'location' => 'location',
            'page' => 'page',
            'phoneNumber' => 'phoneNumber',
            'routeId' => 'routeId',
            'routeName' => 'routeName',
            'sipTrunkId' => 'sipTrunkId',
            'sipUsername' => 'sipUsername',
            'size' => 'size',
            'sortBy' => 'sortBy',
            'sortDirection' => 'sortDirection',
            'startTimeAfter' => 'startTimeAfter',
            'startTimeBefore' => 'startTimeBefore',
            'webrtcIdentity' => 'webrtcIdentity',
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

    public ?string $correlationId;
    public ?string $endpointType;
    public ?\InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\RecordingLocation $location;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $phoneNumber;
    public ?string $routeId;
    public ?string $routeName;
    public ?string $sipTrunkId;
    public ?string $sipUsername;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?\InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\RecordingSortColumn $sortBy;
    public ?\InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\SortDirection $sortDirection;
    public ?string $startTimeAfter;
    public ?string $startTimeBefore;
    public ?string $webrtcIdentity;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $correlationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endpointType = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\RecordingLocation|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $phoneNumber = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $routeId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $routeName = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sipTrunkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sipUsername = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\RecordingSortColumn|null|\SDKGenerator\Runtime\Omitted $sortBy = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8\SortDirection|null|\SDKGenerator\Runtime\Omitted $sortDirection = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeAfter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeBefore = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $webrtcIdentity = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($correlationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->correlationId = $correlationId;
        }
        if ($endpointType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endpointType = $endpointType;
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
        if ($routeId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->routeId = $routeId;
        }
        if ($routeName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->routeName = $routeName;
        }
        if ($sipTrunkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sipTrunkId = $sipTrunkId;
        }
        if ($sipUsername !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sipUsername = $sipUsername;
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
        if ($webrtcIdentity !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->webrtcIdentity = $webrtcIdentity;
        }
        $this->validateLevel('request');
    }
}

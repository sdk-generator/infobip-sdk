<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Calls\Resource1\Dialogs\History;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'callsConfigurationId' => 'callsConfigurationId',
            'childCallId' => 'childCallId',
            'endTimeBefore' => 'endTimeBefore',
            'page' => 'page',
            'parentCallId' => 'parentCallId',
            'size' => 'size',
            'startTimeAfter' => 'startTimeAfter',
            'state' => 'state',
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
    public ?string $callsConfigurationId;
    public ?string $childCallId;
    public ?string $endTimeBefore;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $parentCallId;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?string $startTimeAfter;
    public ?\InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\PublicDialogState $state;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callsConfigurationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $childCallId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $endTimeBefore = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $parentCallId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeAfter = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\PublicDialogState|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($callsConfigurationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callsConfigurationId = $callsConfigurationId;
        }
        if ($childCallId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->childCallId = $childCallId;
        }
        if ($endTimeBefore !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->endTimeBefore = $endTimeBefore;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($parentCallId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->parentCallId = $parentCallId;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($startTimeAfter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->startTimeAfter = $startTimeAfter;
        }
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}

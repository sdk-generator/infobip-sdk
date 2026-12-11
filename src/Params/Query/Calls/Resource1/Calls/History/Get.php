<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Calls\Resource1\Calls\History;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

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
    public ?string $bulkId;
    public ?string $callsConfigurationId;
    public ?string $conferenceId;
    public ?string $dialogId;
    public ?\InfobipSDK\Enums\CallDirectionEnum $direction;
    public ?string $from;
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
    public ?\InfobipSDK\Enums\CallStateEnum $status;
    public ?string $to;
    public ?\InfobipSDK\Enums\CallEndpointTypeEnum $type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $bulkId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $callsConfigurationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $conferenceId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $dialogId = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\CallDirectionEnum|null|\SDKGenerator\Runtime\Omitted $direction = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $from = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $startTimeAfter = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\CallStateEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $to = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\CallEndpointTypeEnum|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($bulkId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->bulkId = $bulkId;
        }
        if ($callsConfigurationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callsConfigurationId = $callsConfigurationId;
        }
        if ($conferenceId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->conferenceId = $conferenceId;
        }
        if ($dialogId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->dialogId = $dialogId;
        }
        if ($direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->direction = $direction;
        }
        if ($from !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->from = $from;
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
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($to !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->to = $to;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}

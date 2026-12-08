<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Audit\Resource1\Logs\Export;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'action' => 'action',
            'description' => 'description',
            'from' => 'from',
            'ipAddress' => 'ipAddress',
            'item' => 'item',
            'limit' => 'limit',
            'to' => 'to',
            'userKey' => 'userKey',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 1,
            'maximum' => 10000,
            'format' => 'int32',
        ],
    ];

    public ?\InfobipSDK\Enums\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1d\Action $action;
    public ?string $description;
    public ?string $from;
    public ?string $ipAddress;
    public ?\InfobipSDK\Enums\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1d\Item $item;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $to;
    public ?string $userKey;

    public function __construct(\InfobipSDK\Enums\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1d\Action|null|\SDKGenerator\Runtime\Omitted $action = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $description = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $from = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ipAddress = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N40143f8c1273929a779db5eeca48aaeec6583ec5c7f80b29e546fbb75ba02e1d\Item|null|\SDKGenerator\Runtime\Omitted $item = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $to = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $userKey = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($action !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->action = $action;
        }
        if ($description !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->description = $description;
        }
        if ($from !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->from = $from;
        }
        if ($ipAddress !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ipAddress = $ipAddress;
        }
        if ($item !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->item = $item;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($to !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->to = $to;
        }
        if ($userKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->userKey = $userKey;
        }
        $this->validateLevel('request');
    }
}

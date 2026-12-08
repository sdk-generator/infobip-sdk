<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Omni\Resource1\Scenarios;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'isDefault' => 'isDefault',
            'limit' => 'limit',
            'page' => 'page',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
        'page' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
    ];

    public ?bool $isDefault;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $isDefault = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($isDefault !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->isDefault = $isDefault;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        $this->validateLevel('request');
    }
}

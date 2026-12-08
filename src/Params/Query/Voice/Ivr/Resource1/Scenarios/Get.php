<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Voice\Ivr\Resource1\Scenarios;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'label' => 'label',
            'lastUsageDateSince' => 'lastUsageDateSince',
            'lastUsageDateUntil' => 'lastUsageDateUntil',
            'name' => 'name',
            'page' => 'page',
            'pageSize' => 'pageSize',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 1,
            'format' => 'int32',
        ],
        'pageSize' => [
            'minimum' => 1,
            'maximum' => 50,
            'format' => 'int32',
        ],
    ];

    public ?string $label;
    public ?string $lastUsageDateSince;
    public ?string $lastUsageDateUntil;
    public ?string $name;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?int $pageSize {
        set {
            $this->assigning('pageSize', $value);
            $this->pageSize = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $label = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $lastUsageDateSince = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $lastUsageDateUntil = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $pageSize = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($label !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->label = $label;
        }
        if ($lastUsageDateSince !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lastUsageDateSince = $lastUsageDateSince;
        }
        if ($lastUsageDateUntil !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lastUsageDateUntil = $lastUsageDateUntil;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($pageSize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->pageSize = $pageSize;
        }
        $this->validateLevel('request');
    }
}

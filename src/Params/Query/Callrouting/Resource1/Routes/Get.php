<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Callrouting\Resource1\Routes;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'nameContains' => 'nameContains',
            'page' => 'page',
            'size' => 'size',
        ],
    ];

    protected const array VALIDATION = [
        'nameContains' => [
            'maxLength' => 255,
        ],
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

    public ?string $nameContains {
        set {
            $this->assigning('nameContains', $value);
            $this->nameContains = $value;
        }
    }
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

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $nameContains = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($nameContains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nameContains = $nameContains;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        $this->validateLevel('request');
    }
}

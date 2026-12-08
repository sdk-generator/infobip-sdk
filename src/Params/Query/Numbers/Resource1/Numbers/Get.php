<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Numbers\Resource1\Numbers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'limit' => 'limit',
            'number' => 'number',
            'page' => 'page',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'format' => 'int32',
        ],
        'page' => [
            'format' => 'int32',
        ],
    ];

    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $number;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $number = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($number !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->number = $number;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        $this->validateLevel('request');
    }
}

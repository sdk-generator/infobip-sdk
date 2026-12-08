<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\NumberRegistration\Resource1\Brands\ByBrandId\Vets;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'page' => 'page',
            'size' => 'size',
            'sort' => 'sort',
        ],
    ];

    protected const array SERIALIZATION = [
        'sort' => 'multi',
    ];

    protected const array VALIDATION = [
        'page' => [
            'format' => 'int32',
        ],
        'size' => [
            'format' => 'int32',
        ],
        'sort' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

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
    /** @var list<string>|null */
    public ?array $sort;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $sort
     */
    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $sort = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($sort !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort = $sort;
        }
        $this->validateLevel('request');
    }
}

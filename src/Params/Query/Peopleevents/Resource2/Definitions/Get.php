<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Peopleevents\Resource2\Definitions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'category' => 'multi',
    ];

    protected const array VALIDATION = [
        'category' => [
            'uniqueItems' => true,
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'channel',
                        'external',
                        'person',
                        'product',
                        'template',
                    ],
                ],
            ],
        ],
        'limit' => [
            'minimum' => 0,
            'maximum' => 2147483647,
            'format' => 'int32',
        ],
        'offset' => [
            'minimum' => 0,
            'maximum' => 2147483647,
            'format' => 'int32',
        ],
    ];

    /** @var list<string>|null */
    public ?array $category;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public ?\InfobipSDK\Enums\DefinitionOrderFieldEnum $orderField;
    public ?\InfobipSDK\Enums\DefinitionOrderDirectionEnum $orderType;
    public ?string $searchText;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $category
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $category = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\DefinitionOrderFieldEnum|null|\SDKGenerator\Runtime\Omitted $orderField = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\DefinitionOrderDirectionEnum|null|\SDKGenerator\Runtime\Omitted $orderType = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $searchText = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($category !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->category = $category;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        if ($orderField !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderField = $orderField;
        }
        if ($orderType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderType = $orderType;
        }
        if ($searchText !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->searchText = $searchText;
        }
        $this->validateLevel('request');
    }
}

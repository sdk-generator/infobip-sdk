<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource2\Persons;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'filter' => 'filter',
            'identifier' => 'identifier',
            'includeTotalCount' => 'includeTotalCount',
            'limit' => 'limit',
            'orderBy' => 'orderBy',
            'page' => 'page',
            'sender' => 'sender',
            'type' => 'type',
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

    public ?string $filter;
    public ?string $identifier;
    public ?bool $includeTotalCount;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $orderBy;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $sender;
    public ?\InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27\PersonUniqueFieldType $type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $filter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $identifier = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $includeTotalCount = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sender = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27\PersonUniqueFieldType|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($filter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->filter = $filter;
        }
        if ($identifier !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->identifier = $identifier;
        }
        if ($includeTotalCount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeTotalCount = $includeTotalCount;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($orderBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderBy = $orderBy;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender = $sender;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}

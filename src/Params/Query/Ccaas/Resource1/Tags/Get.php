<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource1\Tags;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'conversationId' => 'conversationId',
            'limit' => 'limit',
            'name' => 'name',
            'orderBy' => 'orderBy',
            'page' => 'page',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 999,
        ],
    ];

    public ?string $conversationId;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $name;
    public ?string $orderBy;
    public ?int $page;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $conversationId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($conversationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->conversationId = $conversationId;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($orderBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderBy = $orderBy;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        $this->validateLevel('request');
    }
}

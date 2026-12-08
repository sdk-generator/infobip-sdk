<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Settings\Resource2\ApiKeys;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'accountId' => 'accountId',
            'apiKeySecret' => 'apiKeySecret',
            'enabled' => 'enabled',
            'name' => 'name',
            'orderBy' => 'orderBy',
            'orderDirection' => 'orderDirection',
            'page' => 'page',
            'size' => 'size',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'format' => 'int32',
        ],
        'size' => [
            'format' => 'int32',
        ],
    ];

    public ?string $accountId;
    public ?string $apiKeySecret;
    public ?bool $enabled;
    public ?string $name;
    public ?string $orderBy;
    public ?string $orderDirection;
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

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $accountId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $apiKeySecret = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $enabled = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderDirection = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($accountId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->accountId = $accountId;
        }
        if ($apiKeySecret !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->apiKeySecret = $apiKeySecret;
        }
        if ($enabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->enabled = $enabled;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($orderBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderBy = $orderBy;
        }
        if ($orderDirection !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderDirection = $orderDirection;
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

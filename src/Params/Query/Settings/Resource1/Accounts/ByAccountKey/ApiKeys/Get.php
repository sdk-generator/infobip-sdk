<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Settings\Resource1\Accounts\ByAccountKey\ApiKeys;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'enabled' => 'enabled',
            'limit' => 'limit',
            'name' => 'name',
            'publicApiKey' => 'publicApiKey',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'format' => 'int32',
        ],
    ];

    public ?bool $enabled;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $name;
    public ?string $publicApiKey;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $enabled = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $publicApiKey = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($enabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->enabled = $enabled;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        if ($publicApiKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->publicApiKey = $publicApiKey;
        }
        $this->validateLevel('request');
    }
}

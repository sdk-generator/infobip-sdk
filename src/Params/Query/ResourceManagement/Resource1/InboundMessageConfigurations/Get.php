<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\ResourceManagement\Resource1\InboundMessageConfigurations;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'channel',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'channel' => 'channel',
            'configurationKey' => 'configurationKey',
            'countryCode' => 'countryCode',
            'keyword' => 'keyword',
            'number' => 'number',
            'numberKey' => 'numberKey',
            'resource' => 'resource',
            'resourceKey' => 'resourceKey',
        ],
    ];

    protected const array VALIDATION = [
        'countryCode' => [
            'pattern' => '^[A-Z]{2}$',
        ],
        'keyword' => [
            'minLength' => 0,
            'maxLength' => 50,
        ],
    ];

    public \InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\ConfigurationType $channel;
    public ?string $configurationKey;
    public ?string $countryCode {
        set {
            $this->assigning('countryCode', $value);
            $this->countryCode = $value;
        }
    }
    public ?string $keyword {
        set {
            $this->assigning('keyword', $value);
            $this->keyword = $value;
        }
    }
    public ?string $number;
    public ?string $numberKey;
    public ?string $resource;
    public ?string $resourceKey;

    public function __construct(\InfobipSDK\Enums\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553\ConfigurationType $channel, string|null|\SDKGenerator\Runtime\Omitted $configurationKey = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $countryCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $keyword = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $number = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $numberKey = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $resource = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $resourceKey = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->channel = $channel;
        if ($configurationKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->configurationKey = $configurationKey;
        }
        if ($countryCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->countryCode = $countryCode;
        }
        if ($keyword !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->keyword = $keyword;
        }
        if ($number !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->number = $number;
        }
        if ($numberKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->numberKey = $numberKey;
        }
        if ($resource !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->resource = $resource;
        }
        if ($resourceKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->resourceKey = $resourceKey;
        }
        $this->validateLevel('request');
    }
}

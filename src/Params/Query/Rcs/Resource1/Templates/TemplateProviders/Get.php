<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Rcs\Resource1\Templates\TemplateProviders;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'countryCode' => 'countryCode',
            'sender' => 'sender',
        ],
    ];

    public ?string $countryCode;
    public ?string $sender;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $countryCode = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sender = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($countryCode !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->countryCode = $countryCode;
        }
        if ($sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender = $sender;
        }
        $this->validateLevel('request');
    }
}

<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Subscriptions\Resource1\Security;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'page' => 'page',
            'size' => 'size',
        ],
    ];

    public ?string $page;
    public ?string $size;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        $this->validateLevel('request');
    }
}

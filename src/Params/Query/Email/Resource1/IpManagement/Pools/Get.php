<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Email\Resource1\IpManagement\Pools;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'name' => 'name',
        ],
    ];

    protected const array VALIDATION = [
        'name' => [
            'minLength' => 1,
            'maxLength' => 100,
        ],
    ];

    public ?string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        $this->validateLevel('request');
    }
}

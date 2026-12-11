<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Email\Resource1\IpManagement\Pools;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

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

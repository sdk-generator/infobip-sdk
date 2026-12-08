<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Resource2fa\Resource2\Pin;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'ncNeeded' => 'ncNeeded',
        ],
    ];

    public ?bool $ncNeeded;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $ncNeeded = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($ncNeeded !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ncNeeded = $ncNeeded;
        }
        $this->validateLevel('request');
    }
}

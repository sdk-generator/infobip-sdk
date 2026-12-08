<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource2\Companies\Persons;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'domain' => 'domain',
            'externalId' => 'externalId',
            'id' => 'id',
            'name' => 'name',
        ],
    ];

    public ?string $domain;
    public ?string $externalId;
    public ?int $id;
    public ?string $name;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $domain = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $externalId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($domain !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->domain = $domain;
        }
        if ($externalId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->externalId = $externalId;
        }
        if ($id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->id = $id;
        }
        if ($name !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->name = $name;
        }
        $this->validateLevel('request');
    }
}

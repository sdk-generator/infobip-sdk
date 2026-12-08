<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource2\Companies;

final class Patch extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'domain' => 'domain',
            'externalId' => 'externalId',
            'id' => 'id',
            'name' => 'name',
            'replaceDomains' => 'replaceDomains',
            'replaceTags' => 'replaceTags',
        ],
    ];

    public ?string $domain;
    public ?string $externalId;
    public ?int $id;
    public ?string $name;
    public ?bool $replaceDomains;
    public ?bool $replaceTags;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $domain = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $externalId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $id = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $name = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $replaceDomains = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $replaceTags = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($replaceDomains !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->replaceDomains = $replaceDomains;
        }
        if ($replaceTags !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->replaceTags = $replaceTags;
        }
        $this->validateLevel('request');
    }
}

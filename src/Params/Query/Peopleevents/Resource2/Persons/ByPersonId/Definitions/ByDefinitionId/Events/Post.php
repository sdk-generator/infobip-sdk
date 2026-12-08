<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Peopleevents\Resource2\Persons\ByPersonId\Definitions\ByDefinitionId\Events;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'identifierType',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'createPerson' => 'createPerson',
            'identifierType' => 'identifierType',
        ],
    ];

    public ?bool $createPerson;
    public \InfobipSDK\Enums\Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864\PersonUniqueFieldType $identifierType;

    public function __construct(\InfobipSDK\Enums\Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864\PersonUniqueFieldType $identifierType, bool|null|\SDKGenerator\Runtime\Omitted $createPerson = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($createPerson !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createPerson = $createPerson;
        }
        $this->identifierType = $identifierType;
        $this->validateLevel('request');
    }
}

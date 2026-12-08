<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource2\CustomAttributes\ByName\Append;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'identifier' => 'identifier',
            'sender' => 'sender',
            'type' => 'type',
        ],
    ];

    public ?string $identifier;
    public ?string $sender;
    public ?\InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27\PersonUniqueFieldType $type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $identifier = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sender = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N67ea2a2f468d202db25df7b2d86e54c3628a74b47c8fd9cf8429d0e9a038dd27\PersonUniqueFieldType|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($identifier !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->identifier = $identifier;
        }
        if ($sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender = $sender;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}

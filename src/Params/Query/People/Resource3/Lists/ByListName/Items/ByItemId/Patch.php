<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource3\Lists\ByListName\Items\ByItemId;

final class Patch extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'identifier',
        'type',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'identifier' => 'identifier',
            'sender' => 'sender',
            'type' => 'type',
        ],
    ];

    protected const array VALIDATION = [
        'identifier' => [
            'minLength' => 1,
        ],
    ];

    public string $identifier {
        set {
            $this->assigning('identifier', $value);
            $this->identifier = $value;
        }
    }
    public ?string $sender;
    public \InfobipSDK\Enums\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2\PersonUniqueFieldType $type;

    public function __construct(string $identifier, \InfobipSDK\Enums\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2\PersonUniqueFieldType $type, string|null|\SDKGenerator\Runtime\Omitted $sender = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->identifier = $identifier;
        if ($sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender = $sender;
        }
        $this->type = $type;
        $this->validateLevel('request');
    }
}

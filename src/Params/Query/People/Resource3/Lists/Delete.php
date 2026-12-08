<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource3\Lists;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'identifier',
        'listNames',
        'type',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'identifier' => 'identifier',
            'listNames' => 'listNames',
            'sender' => 'sender',
            'type' => 'type',
        ],
    ];

    protected const array SERIALIZATION = [
        'listNames' => 'multi',
    ];

    protected const array VALIDATION = [
        'identifier' => [
            'minLength' => 1,
        ],
        'listNames' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    public string $identifier {
        set {
            $this->assigning('identifier', $value);
            $this->identifier = $value;
        }
    }
    /** @var list<string> */
    public array $listNames;
    public ?string $sender;
    public \InfobipSDK\Enums\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2\PersonUniqueFieldType $type;

    /**
     * @param list<string> $listNames
     */
    public function __construct(string $identifier, array $listNames, \InfobipSDK\Enums\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2\PersonUniqueFieldType $type, string|null|\SDKGenerator\Runtime\Omitted $sender = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->identifier = $identifier;
        $this->listNames = $listNames;
        if ($sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender = $sender;
        }
        $this->type = $type;
        $this->validateLevel('request');
    }
}

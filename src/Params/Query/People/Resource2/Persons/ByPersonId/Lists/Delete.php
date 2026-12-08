<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource2\Persons\ByPersonId\Lists;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'listNames',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'listNames' => 'listNames',
        ],
    ];

    protected const array SERIALIZATION = [
        'listNames' => 'multi',
    ];

    protected const array VALIDATION = [
        'listNames' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string> */
    public array $listNames;

    /**
     * @param list<string> $listNames
     */
    public function __construct(array $listNames)
    {
        $this->listNames = $listNames;
        $this->validateLevel('request');
    }
}

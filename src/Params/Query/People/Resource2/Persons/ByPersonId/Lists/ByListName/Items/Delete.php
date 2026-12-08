<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'itemIds',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'itemIds' => 'itemIds',
        ],
    ];

    protected const array SERIALIZATION = [
        'itemIds' => 'multi',
    ];

    protected const array VALIDATION = [
        'itemIds' => [
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string> */
    public array $itemIds;

    /**
     * @param list<string> $itemIds
     */
    public function __construct(array $itemIds)
    {
        $this->itemIds = $itemIds;
        $this->validateLevel('request');
    }
}

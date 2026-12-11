<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items;

final class ByItemId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'itemId',
        'listName',
        'personId',
    ];

    protected const array VALIDATION = [
        'listName' => [
            'minLength' => 1,
        ],
        'personId' => [
            'minimum' => 1,
        ],
    ];

    public string $itemId;
    public string $listName {
        set {
            $this->assigning('listName', $value);
            $this->listName = $value;
        }
    }
    public int $personId {
        set {
            $this->assigning('personId', $value);
            $this->personId = $value;
        }
    }

    public function __construct(string $itemId, string $listName, int $personId)
    {
        $this->itemId = $itemId;
        $this->listName = $listName;
        $this->personId = $personId;
        $this->validateLevel('request');
    }
}

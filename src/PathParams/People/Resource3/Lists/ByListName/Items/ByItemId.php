<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\People\Resource3\Lists\ByListName\Items;

final class ByItemId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'itemId',
        'listName',
    ];

    protected const array VALIDATION = [
        'listName' => [
            'minLength' => 1,
        ],
    ];

    public string $itemId;
    public string $listName {
        set {
            $this->assigning('listName', $value);
            $this->listName = $value;
        }
    }

    public function __construct(string $itemId, string $listName)
    {
        $this->itemId = $itemId;
        $this->listName = $listName;
        $this->validateLevel('request');
    }
}

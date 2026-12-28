<?php
declare(strict_types=1);

namespace InfobipSDK\Path\People\Resource2\Persons\ByPersonId\Lists\ByListName\Items;

use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Request\UriParams;

final class ByItemId extends UriParams
{
    public string $itemId;

    #[Length(min: 1)]
    public string $listName;

    #[Range(min: 1)]
    public int $personId;
}

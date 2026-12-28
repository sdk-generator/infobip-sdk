<?php
declare(strict_types=1);

namespace InfobipSDK\Path\People\Resource3\Lists\ByListName\Items;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByItemId extends UriParams
{
    public string $itemId;

    #[Length(min: 1)]
    public string $listName;
}

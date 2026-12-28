<?php
declare(strict_types=1);

namespace InfobipSDK\Path\People\Resource3\Lists\ByListName;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Items extends UriParams
{
    #[Length(min: 1)]
    public string $listName;
}

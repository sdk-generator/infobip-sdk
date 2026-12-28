<?php
declare(strict_types=1);

namespace InfobipSDK\Path\People\Resource3\Lists;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByListName extends UriParams
{
    #[Length(min: 1)]
    public string $listName;
}

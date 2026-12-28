<?php
declare(strict_types=1);

namespace InfobipSDK\Path\People\Resource2\Persons\ByPersonId\Lists;

use \SDKRuntime\Attributes\{Length, Range};
use \SDKRuntime\Request\UriParams;

final class ByListName extends UriParams
{
    #[Length(min: 1)]
    public string $listName;

    #[Range(min: 1)]
    public int $personId;
}

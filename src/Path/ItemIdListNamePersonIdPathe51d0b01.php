<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Request\UriParams;

final class ItemIdListNamePersonIdPathe51d0b01 extends UriParams
{
    #[Required]
    public string $itemId;

    #[Required, Length(min: 1)]
    public string $listName;

    #[Required, Range(min: 1)]
    public int $personId;
}

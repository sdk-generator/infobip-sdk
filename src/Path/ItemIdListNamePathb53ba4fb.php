<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class ItemIdListNamePathb53ba4fb extends UriParams
{
    #[Required]
    public string $itemId;

    #[Required, Length(min: 1)]
    public string $listName;
}

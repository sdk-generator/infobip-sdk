<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CatalogIdItemIdPath extends UriParams
{
    #[Required]
    public int $catalogId;

    #[Required]
    public int $itemId;
}

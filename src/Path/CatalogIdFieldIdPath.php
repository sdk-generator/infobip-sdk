<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class CatalogIdFieldIdPath extends UriParams
{
    #[Required]
    public int $catalogId;

    #[Required]
    public string $fieldId;
}

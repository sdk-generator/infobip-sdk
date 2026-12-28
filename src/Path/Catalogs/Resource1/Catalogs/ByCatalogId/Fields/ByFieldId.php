<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Catalogs\Resource1\Catalogs\ByCatalogId\Fields;

use \SDKRuntime\Request\UriParams;

final class ByFieldId extends UriParams
{
    public int $catalogId;

    public string $fieldId;
}

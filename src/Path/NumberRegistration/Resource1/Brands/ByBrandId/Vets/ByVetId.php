<?php
declare(strict_types=1);

namespace InfobipSDK\Path\NumberRegistration\Resource1\Brands\ByBrandId\Vets;

use \SDKRuntime\Request\UriParams;

final class ByVetId extends UriParams
{
    public string $brandId;

    public string $vetId;
}

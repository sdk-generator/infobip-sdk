<?php
declare(strict_types=1);

namespace InfobipSDK\Path\NumberRegistration\Resource1\Brands\ByBrandId\Vets\ByVetId;

use \SDKRuntime\Request\UriParams;

final class Report extends UriParams
{
    public string $brandId;

    public string $vetId;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class BrandIdVetIdPath80227f5d extends UriParams
{
    #[Required]
    public string $brandId;

    #[Required]
    public string $vetId;
}

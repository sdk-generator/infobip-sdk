<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class BrandIdVetIdPathcc6fc6b1 extends UriParams
{
    #[Required]
    public string $brandId;

    #[Required]
    public string $vetId;
}

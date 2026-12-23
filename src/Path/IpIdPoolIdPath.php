<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IpIdPoolIdPath extends UriParams
{
    #[Required]
    public string $ipId;

    #[Required]
    public string $poolId;
}

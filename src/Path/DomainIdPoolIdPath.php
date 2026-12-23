<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\UriParams;

final class DomainIdPoolIdPath extends UriParams
{
    #[Required, Range(min: 1)]
    public int $domainId;

    #[Required]
    public string $poolId;
}

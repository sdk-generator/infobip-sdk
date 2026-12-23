<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class ChildCallIdParentCallIdPath extends UriParams
{
    #[Required]
    public string $childCallId;

    #[Required]
    public string $parentCallId;
}

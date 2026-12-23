<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class ApplicationIdPath extends UriParams
{
    #[Required, Length(max: 255)]
    public string $applicationId;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Provisioning\Resource1\Applications;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByApplicationId extends UriParams
{
    #[Length(max: 255)]
    public string $applicationId;
}

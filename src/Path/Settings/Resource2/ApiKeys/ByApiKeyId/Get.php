<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Settings\Resource2\ApiKeys\ByApiKeyId;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Get extends UriParams
{
    #[Length(min: 1)]
    public string $apiKeyId;
}

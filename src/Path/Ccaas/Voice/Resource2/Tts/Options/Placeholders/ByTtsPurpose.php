<?php
declare(strict_types=1);

namespace InfobipSDK\Path\Ccaas\Voice\Resource2\Tts\Options\Placeholders;

use \InfobipSDK\Enums\TtsPurposeApiModel;
use \SDKRuntime\Request\UriParams;

final class ByTtsPurpose extends UriParams
{
    public TtsPurposeApiModel $ttsPurpose;
}

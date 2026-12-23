<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\TtsPurposeApiModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class TtsPurposePath extends UriParams
{
    #[Required]
    public TtsPurposeApiModel $ttsPurpose;
}

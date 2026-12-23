<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TtsPurposeApiModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class TtsPurposePath extends UriParams
{
    #[Required]
    public B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TtsPurposeApiModel $ttsPurpose;
}

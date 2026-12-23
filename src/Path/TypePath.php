<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ImageType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class TypePath extends UriParams
{
    #[Required]
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ImageType $type;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\Path;

use \InfobipSDK\Enums\ImageType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class TypePath extends UriParams
{
    #[Required]
    public ImageType $type;
}

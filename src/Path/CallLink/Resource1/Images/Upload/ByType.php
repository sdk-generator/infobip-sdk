<?php
declare(strict_types=1);

namespace InfobipSDK\Path\CallLink\Resource1\Images\Upload;

use \InfobipSDK\Enums\ImageType;
use \SDKRuntime\Request\UriParams;

final class ByType extends UriParams
{
    public ImageType $type;
}

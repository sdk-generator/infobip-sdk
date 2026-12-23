<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class MediaTemplateBodyContent extends DTO
{
    #[RequestOnly]
    public Strings $placeholders;
}

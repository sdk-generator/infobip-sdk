<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class MediaTemplateBodyContent extends DTO
{
    #[RequestOnly]
    public Strings $placeholders;
}

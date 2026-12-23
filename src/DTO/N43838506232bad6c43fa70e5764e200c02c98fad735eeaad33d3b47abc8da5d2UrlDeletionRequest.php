<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N43838506232bad6c43fa70e5764e200c02c98fad735eeaad33d3b47abc8da5d2UrlDeletionRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $url;
}

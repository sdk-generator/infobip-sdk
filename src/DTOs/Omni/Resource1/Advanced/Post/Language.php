<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Omni\Resource1\Advanced\Post;

use \InfobipSDK\Enums\LanguageCode;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Language extends DTO
{
    #[RequestOnly]
    public LanguageCode $languageCode;
}

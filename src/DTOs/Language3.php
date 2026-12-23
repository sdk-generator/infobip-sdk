<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LanguageCode;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Language3 extends DTO
{
    #[RequestOnly]
    public LanguageCode $languageCode;
}

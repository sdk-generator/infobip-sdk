<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LanguageCode;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Language3 extends DTO
{
    #[RequestOnly]
    public LanguageCode $languageCode;
}

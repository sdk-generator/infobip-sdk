<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SmsData;

use \InfobipSDK\Enums\SmsLanguageLanguageCode;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class Language extends DTO
{
    #[RequestOnly]
    public SmsLanguageLanguageCode $languageCode;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LocalizationType;
use \InfobipSDK\Enums\CallLink\Resource1\Configs\Get\LanguageCode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PresetLocalization extends DTO
{
    public LocalizationType $type;

    #[Required]
    public LanguageCode $languageCode;
}

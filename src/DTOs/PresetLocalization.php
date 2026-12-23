<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{LanguageCode2, LocalizationType};
use \SDKRuntime\Models\DTO;

final class PresetLocalization extends DTO
{
    public LocalizationType $type;

    public LanguageCode2 $languageCode;
}

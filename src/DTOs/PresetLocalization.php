<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{LocalizationType, PresetLocalizationLanguageCode};
use \SDKRuntime\Models\DTO;

final class PresetLocalization extends DTO
{
    public LocalizationType $type;

    public PresetLocalizationLanguageCode $languageCode;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\LanguageCode;
use \SDKRuntime\Models\DTO;

final class SmsLanguage extends DTO
{
    public LanguageCode $languageCode;

    public bool $lockingShift;

    public bool $singleShift;
}

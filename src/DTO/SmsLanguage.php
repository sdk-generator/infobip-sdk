<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\LanguageCode;
use \SDKRuntime\Models\DTO;

final class SmsLanguage extends DTO
{
    public LanguageCode $languageCode;

    public bool $lockingShift;

    public bool $singleShift;
}
